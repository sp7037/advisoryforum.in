<?php

declare(strict_types=1);

/**
 * Public document-root wrapper for /api/contact.php
 *
 * Derives account home from the live path so hard-coded account placeholders
 * are never required. Private backend and config remain outside the web root.
 *
 * Expected layout:
 *   {accountHome}/advisoryforum.in/api/contact.php   (this file)
 *   {accountHome}/advisoryforum-server/              (private backend)
 *   {accountHome}/private/advisoryforum-config.php   (secrets)
 */

$accountHome = dirname(__DIR__, 2);
$serverRoot = getenv('AF_SERVER_ROOT') ?: ($accountHome . DIRECTORY_SEPARATOR . 'advisoryforum-server');
$configPath = $_SERVER['AF_CONFIG_PATH']
    ?? (getenv('AF_CONFIG_PATH') ?: ($accountHome . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . 'advisoryforum-config.php'));

putenv('AF_SERVER_ROOT=' . $serverRoot);
$_SERVER['AF_SERVER_ROOT'] = $serverRoot;
$_SERVER['AF_CONFIG_PATH'] = $configPath;

$endpoint = rtrim($serverRoot, '/\\') . DIRECTORY_SEPARATOR . 'api' . DIRECTORY_SEPARATOR . 'contact.php';
if (!is_file($endpoint)) {
    http_response_code(503);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => false,
        'message' => 'Service temporarily unavailable.',
        'code' => 'SERVICE_UNAVAILABLE',
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

require $endpoint;
