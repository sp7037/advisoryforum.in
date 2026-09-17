<?php

declare(strict_types=1);

namespace AdvisoryForum;

final class FormSecurity
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $storage = $config['storage_path'] ?? sys_get_temp_dir() . '/advisoryforum';
        if (!is_dir($storage)) {
            @mkdir($storage, 0700, true);
        }
        $rateDir = rtrim($storage, '/\\') . DIRECTORY_SEPARATOR . 'rate-limit';
        if (!is_dir($rateDir)) {
            @mkdir($rateDir, 0700, true);
        }
        $this->config['storage_path'] = $storage;
        $this->config['rate_dir'] = $rateDir;
    }

    public function assertPost(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            Response::error('Method not allowed.', 405, 'method');
        }
    }

    public function assertOrigin(): void
    {
        $allowed = $this->config['allowed_origins'] ?? [];
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $referer = $_SERVER['HTTP_REFERER'] ?? '';

        if ($origin !== '') {
            if (!$this->originAllowed($origin, $allowed)) {
                Response::error('Request rejected.', 403, 'origin');
            }
            return;
        }

        if ($referer !== '') {
            $parts = parse_url($referer);
            if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
                Response::error('Request rejected.', 403, 'origin');
            }
            $refOrigin = $parts['scheme'] . '://' . $parts['host']
                . (isset($parts['port']) ? ':' . $parts['port'] : '');
            if (!$this->originAllowed($refOrigin, $allowed)) {
                Response::error('Request rejected.', 403, 'origin');
            }
            return;
        }

        // Same-origin form posts from some browsers may omit Origin; require Referer or Origin.
        Response::error('Request rejected.', 403, 'origin');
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
            Response::error('Submission too large.', 413, 'size');
        }
    }

    /** @return array<string, mixed> */
    public function readJsonOrForm(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? $_SERVER['HTTP_CONTENT_TYPE'] ?? '';
        if (stripos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            if ($raw === false || $raw === '') {
                Response::error('Empty request.', 400, 'payload');
            }
            $data = json_decode($raw, true);
            if (!is_array($data)) {
                Response::error('Invalid request.', 400, 'payload');
            }
            return $data;
        }

        return $_POST;
    }

    public function checkHoneypot(array $data): void
    {
        $hp = trim((string) ($data['website'] ?? $data['hp_field'] ?? ''));
        if ($hp !== '') {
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
        $min = (int) ($this->config['min_submit_seconds'] ?? 4);
        if ($started <= 0 || (time() - $started) < $min) {
            Response::error('Please take a moment to complete the form and try again.', 429, 'timing');
        }
        if ((time() - $started) > 86400) {
            Response::error('This form session expired. Please refresh the page and try again.', 400, 'timing');
        }
    }

    public function enforceRateLimit(string $bucket): void
    {
        $max = (int) ($this->config['rate_limit_max'] ?? 5);
        $window = (int) ($this->config['rate_limit_window_seconds'] ?? 3600);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $key = hash('sha256', $bucket . '|' . $ip);
        $file = $this->config['rate_dir'] . DIRECTORY_SEPARATOR . $key . '.json';

        $now = time();
        $entries = [];
        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $entries = array_values(array_filter(
                    $decoded,
                    static fn ($t) => is_int($t) && ($now - $t) < $window
                ));
            }
        }

        if (count($entries) >= $max) {
            Response::error('Too many submissions. Please try again later.', 429, 'rate');
        }

        $entries[] = $now;
        file_put_contents($file, json_encode($entries), LOCK_EX);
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
            Response::error('Invalid input.', 400, 'header');
        }
        // Reject header-injection patterns even inside multi-line bodies
        if (preg_match('/(?mi)^(to|cc|bcc|content-type|mime-version|reply-to)\s*:/m', $value)) {
            Response::error('Invalid input.', 400, 'header');
        }
    }

    public function requireEmail(string $email): string
    {
        $email = $this->cleanText($email, 200);
        $this->assertNoHeaderInjection($email, false);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Response::error('Please provide a valid email address.', 422, 'email');
        }
        return $email;
    }

    public function requireText(string $value, string $label, int $min, int $max, bool $allowNewlines = false): string
    {
        $value = $this->cleanText($value, $max);
        $this->assertNoHeaderInjection($value, $allowNewlines);
        if (mb_strlen($value) < $min) {
            Response::error($label . ' is required.', 422, 'required');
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
            Response::error('Please select a valid ' . $label . '.', 422, 'list');
        }
        return $value;
    }

    public function requireTrue($flag, string $message): void
    {
        $ok = $flag === true || $flag === 1 || $flag === '1' || $flag === 'true' || $flag === 'on';
        if (!$ok) {
            Response::error($message, 422, 'confirm');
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
