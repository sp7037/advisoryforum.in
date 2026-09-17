<?php

declare(strict_types=1);

namespace AdvisoryForum;

final class FormSecurity
{
    /** Safe production defaults — always accepted even if config omits allowed_origins. */
    private const DEFAULT_ALLOWED_ORIGINS = [
        'https://advisoryforum.in',
        'https://www.advisoryforum.in',
    ];

    private array $config;
    private string $endpoint;

    public function __construct(array $config, string $endpoint = 'unknown')
    {
        $this->endpoint = $endpoint;
        $this->config = $config;

        $storage = $config['storage_path'] ?? (dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage');
        if (!is_dir($storage)) {
            @mkdir($storage, 0700, true);
        }
        $rateDir = rtrim($storage, '/\\') . DIRECTORY_SEPARATOR . 'rate-limit';
        if (!is_dir($rateDir)) {
            @mkdir($rateDir, 0700, true);
        }
        $this->config['storage_path'] = $storage;
        $this->config['rate_dir'] = $rateDir;
        $this->config['allowed_origins'] = $this->resolveAllowedOrigins($config['allowed_origins'] ?? null);
    }

    /** @return list<string> */
    public function allowedOrigins(): array
    {
        return $this->config['allowed_origins'];
    }

    /** @param mixed $configured */
    private function resolveAllowedOrigins($configured): array
    {
        $origins = self::DEFAULT_ALLOWED_ORIGINS;
        if (is_array($configured)) {
            foreach ($configured as $item) {
                $item = rtrim(trim((string) $item), '/');
                if ($item !== '' && !in_array($item, $origins, true)) {
                    $origins[] = $item;
                }
            }
        }
        return $origins;
    }

    private function reject(string $publicMessage, int $status, string $reasonCode): void
    {
        SecurityLog::rejection($this->config, $this->endpoint, $reasonCode, $status);
        Response::error($publicMessage, $status, $reasonCode);
    }

    public function assertPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            $this->reject('Method not allowed.', 405, 'METHOD_NOT_ALLOWED');
        }
    }

    public function assertOrigin(): void
    {
        $allowed = $this->config['allowed_origins'];
        $origin = trim((string) ($_SERVER['HTTP_ORIGIN'] ?? ''));
        $referer = trim((string) ($_SERVER['HTTP_REFERER'] ?? ''));

        if ($origin !== '') {
            if (!$this->originAllowed($origin, $allowed)) {
                $this->reject('Request rejected.', 403, 'ORIGIN_REJECTED');
            }
            return;
        }

        if ($referer !== '') {
            $parts = parse_url($referer);
            if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
                $this->reject('Request rejected.', 403, 'ORIGIN_REJECTED');
            }
            $refOrigin = $parts['scheme'] . '://' . $parts['host']
                . (isset($parts['port']) ? ':' . $parts['port'] : '');
            if (!$this->originAllowed($refOrigin, $allowed)) {
                $this->reject('Request rejected.', 403, 'ORIGIN_REJECTED');
            }
            return;
        }

        // Same-origin form posts from some browsers may omit Origin; require Referer or Origin.
        $this->reject('Request rejected.', 403, 'ORIGIN_REJECTED');
    }

    private function originAllowed(string $origin, array $allowed): bool
    {
        $origin = rtrim($origin, '/');
        foreach ($allowed as $item) {
            if ($origin === rtrim((string) $item, '/')) {
                return true;
            }
        }
        return false;
    }

    public function assertPayloadSize(int $maxBytes = 100000): void
    {
        $len = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
        if ($len > $maxBytes) {
            $this->reject('Submission too large.', 413, 'PAYLOAD_TOO_LARGE');
        }
    }

    /** @return array<string, mixed> */
    public function readJsonOrForm(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            if ($raw === false || $raw === '') {
                $this->reject('Empty request.', 400, 'EMPTY_BODY');
            }
            $data = json_decode($raw, true);
            if (!is_array($data)) {
                $this->reject('Invalid request.', 400, 'INVALID_JSON');
            }
            return $data;
        }

        return $_POST;
    }

    public function checkHoneypot(array $data): void
    {
        $hp = trim((string) ($data['website'] ?? $data['hp_field'] ?? ''));
        if ($hp !== '') {
            SecurityLog::rejection($this->config, $this->endpoint, 'HONEYPOT_TRIGGERED', 200);
            // Silent success-shaped rejection for bots
            Response::success(
                ['reference' => $this->fakeReference()],
                'Thank you. Your message has been received by the Institutional Compliance & Public Interest Desk.'
            );
        }
    }

    public function checkTiming(array $data): void
    {
        $started = (int) ($data['form_started_at'] ?? 0);
        // Frontend sends Unix seconds (Math.floor(Date.now() / 1000)).
        $min = (int) ($this->config['min_submit_seconds'] ?? 4);
        $maxAge = (int) ($this->config['max_form_age_seconds'] ?? 86400);
        if ($maxAge < 3600) {
            $maxAge = 86400;
        }

        if ($started <= 0) {
            $this->reject('Please take a moment to complete the form and try again.', 429, 'FORM_TOO_FAST');
        }

        // Reject millisecond timestamps accidentally sent as-is (year ~50,000+).
        if ($started > 100000000000) {
            $this->reject('Please refresh the page and try again.', 400, 'FORM_EXPIRED');
        }

        $age = time() - $started;
        if ($age < $min) {
            $this->reject('Please take a moment to complete the form and try again.', 429, 'FORM_TOO_FAST');
        }
        if ($age > $maxAge) {
            $this->reject('This form session expired. Please refresh the page and try again.', 400, 'FORM_EXPIRED');
        }
    }

    public function enforceRateLimit(string $bucket): void
    {
        $max = (int) ($this->config['rate_limit_max'] ?? 5);
        $window = (int) ($this->config['rate_limit_window_seconds'] ?? 3600);
        if ($max < 1) {
            $max = 5;
        }
        if ($window < 1) {
            $window = 3600;
        }

        // Use REMOTE_ADDR only — do not trust client-controlled forwarding headers.
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $key = hash('sha256', $bucket . '|' . $ip);
        $file = $this->config['rate_dir'] . DIRECTORY_SEPARATOR . $key . '.json';

        $now = time();
        $entries = [];
        $fh = @fopen($file, 'c+');
        if ($fh === false) {
            // If storage is not writable, fail open for availability but log.
            SecurityLog::rejection($this->config, $this->endpoint, 'RATE_STORE_UNAVAILABLE', 503);
            return;
        }

        $limited = false;
        try {
            if (!flock($fh, LOCK_EX)) {
                return;
            }
            $raw = stream_get_contents($fh);
            if (is_string($raw) && $raw !== '') {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    $entries = array_values(array_filter(
                        $decoded,
                        static fn ($t) => is_int($t) && ($now - $t) < $window
                    ));
                }
            }

            if (count($entries) >= $max) {
                $limited = true;
            } else {
                $entries[] = $now;
                ftruncate($fh, 0);
                rewind($fh);
                fwrite($fh, (string) json_encode($entries));
                fflush($fh);
            }
            flock($fh, LOCK_UN);
        } finally {
            fclose($fh);
        }

        if ($limited) {
            $this->reject('Too many submissions. Please try again later.', 429, 'RATE_LIMITED');
        }
    }

    public function cleanText(string $value, int $maxLen): string
    {
        $value = str_replace(["\r\n", "\r"], "\n", $value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        $value = trim($value);
        if (mb_strlen($value) > $maxLen) {
            $value = mb_substr($value, 0, $maxLen);
        }
        return $value;
    }

    public function assertNoHeaderInjection(string $value, bool $allowNewlines = false): void
    {
        if (!$allowNewlines && preg_match('/[\r\n]/', $value)) {
            $this->reject('Invalid input.', 400, 'HEADER_INJECTION');
        }
        if (preg_match('/(?mi)^(to|cc|bcc|content-type|mime-version|reply-to)\s*:/m', $value)) {
            $this->reject('Invalid input.', 400, 'HEADER_INJECTION');
        }
    }

    public function requireEmail(string $email): string
    {
        $email = $this->cleanText($email, 200);
        $this->assertNoHeaderInjection($email, false);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->reject('Please provide a valid email address.', 422, 'INVALID_EMAIL');
        }
        return $email;
    }

    public function requireText(string $value, string $label, int $min, int $max, bool $allowNewlines = false): string
    {
        $value = $this->cleanText($value, $max);
        $this->assertNoHeaderInjection($value, $allowNewlines);
        if (mb_strlen($value) < $min) {
            $this->reject($label . ' is required.', 422, 'REQUIRED_FIELD');
        }
        return $value;
    }

    public function optionalText(string $value, int $max, bool $allowNewlines = false): string
    {
        $value = $this->cleanText($value, $max);
        $this->assertNoHeaderInjection($value, $allowNewlines);
        return $value;
    }

    public function requireInList(string $value, array $allowed, string $label): string
    {
        $value = $this->cleanText($value, 200);
        if (!in_array($value, $allowed, true)) {
            $this->reject('Please select a valid ' . $label . '.', 422, 'INVALID_CHOICE');
        }
        return $value;
    }

    public function requireTrue($flag, string $message): void
    {
        $ok = $flag === true || $flag === 1 || $flag === '1' || $flag === 'true' || $flag === 'on';
        if (!$ok) {
            $this->reject($message, 422, 'CONFIRMATION_REQUIRED');
        }
    }

    public function makeReference(): string
    {
        $year = date('Y');
        $rand = strtoupper(bin2hex(random_bytes(4)));
        return 'IAF-' . $year . '-' . $rand;
    }

    private function fakeReference(): string
    {
        return $this->makeReference();
    }

    public function plain(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
