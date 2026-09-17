<?php
/**
 * Production wrapper for public_html/api/contact.php
 * Edit AF_SERVER_ROOT to the private server path on the host.
 */
putenv('AF_SERVER_ROOT=' . (getenv('AF_SERVER_ROOT') ?: '/home/ACCOUNT/private/advisoryforum-server'));
$_SERVER['AF_CONFIG_PATH'] = $_SERVER['AF_CONFIG_PATH'] ?? '/home/ACCOUNT/private/advisoryforum-config.php';
require rtrim((string) getenv('AF_SERVER_ROOT'), '/\\') . '/api/contact.php';
