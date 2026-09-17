<?php

declare(strict_types=1);

/**
 * Shared bootstrap for Advisory Forum mail API endpoints.
 */

$serverRoot = getenv('AF_SERVER_ROOT') ?: __DIR__;
$autoload = rtrim($serverRoot, '/\\') . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';
if (!is_file($autoload)) {
    // Fallback when bootstrap lives beside vendor (local XAMPP layout)
    $autoload = __DIR__ . '/vendor/autoload.php';
}
if (!is_file($autoload)) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'message' => 'Server dependencies are not installed.',
        'code' => 'vendor',
    ]);
    exit;
}

require $autoload;

use AdvisoryForum\Mailer;
use AdvisoryForum\Response;

// CORS: reflect only allowed origins (set after config load for accuracy)
$config = Mailer::loadConfig();

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowed = $config['allowed_origins'] ?? [];
if ($origin !== '' && in_array(rtrim($origin, '/'), array_map(static fn ($o) => rtrim((string) $o, '/'), $allowed), true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
