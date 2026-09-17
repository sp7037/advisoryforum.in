<?php

declare(strict_types=1);

namespace AdvisoryForum;

final class Response
{
    public static function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function error(string $message, int $status = 400, ?string $code = null): void
    {
        $body = ['ok' => false, 'message' => $message];
        if ($code !== null) {
            $body['code'] = $code;
        }
        self::json($body, $status);
    }

    public static function success(array $data, string $message): void
    {
        self::json(array_merge(['ok' => true, 'message' => $message], $data));
    }
}
