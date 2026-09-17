<?php

declare(strict_types=1);

namespace AdvisoryForum;

/**
 * Privacy-preserving rejection diagnostics for private storage only.
 * Never logs message bodies, emails, phones, org names, or SMTP secrets.
 */
final class SecurityLog
{
    public static function rejection(
        array $config,
        string $endpoint,
        string $reasonCode,
        int $httpStatus
    ): void {
        try {
            $storage = (string) ($config['storage_path'] ?? '');
            if ($storage === '') {
                return;
            }
            $dir = rtrim($storage, '/\\') . DIRECTORY_SEPARATOR . 'security-log';
            if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
                return;
            }

            $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
            $ipHash = $ip !== '' ? hash('sha256', 'af-ip|' . $ip) : 'unknown';

            $line = json_encode([
                'ts' => gmdate('c'),
                'endpoint' => $endpoint,
                'reason' => $reasonCode,
                'status' => $httpStatus,
                'ip_hash' => $ipHash,
            ], JSON_UNESCAPED_SLASHES);

            if ($line === false) {
                return;
            }

            $file = $dir . DIRECTORY_SEPARATOR . 'rejections-' . gmdate('Y-m-d') . '.log';
            @file_put_contents($file, $line . "\n", FILE_APPEND | LOCK_EX);
        } catch (\Throwable $e) {
            // Logging must never break form processing.
        }
    }
}
