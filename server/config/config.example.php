<?php

/**
 * EXAMPLE configuration only — copy to a private config file and fill secrets locally / on the server.
 *
 * Preferred production location (OUTSIDE the web document root), e.g.:
 *   /home/CPANEL_USERNAME/private/advisoryforum-config.php
 *
 * Then set AF_CONFIG_PATH to that path (deploy wrappers already support this).
 *
 * NEVER commit a real mailbox password.
 *
 * SMTP host / username / From use the official domain mailbox.
 * SMTP port and encryption: take the exact values from
 *   cPanel → Email Accounts → secretary@advisoryforum.in → Connect Devices
 * Do not guess port or encryption.
 */

return [
    // Production website SMTP (domain mailbox — not Gmail)
    'smtp_host' => 'mail.advisoryforum.in',
    'smtp_port' => 0, // SET FROM CPANEL CONNECT DEVICES
    'smtp_encryption' => 'SET_FROM_CPANEL', // typically 'tls' or 'ssl' — use Connect Devices values
    'smtp_username' => 'secretary@advisoryforum.in',
    'smtp_password' => 'CHANGE_ME', // mailbox password — never commit the real value

    // Envelope From = authenticated domain mailbox
    'from_email' => 'secretary@advisoryforum.in',
    'from_name' => 'Indian Advisory Forum',

    // Desk recipient (same mailbox for v1)
    'recipient_email' => 'secretary@advisoryforum.in',
    'public_contact_email' => 'secretary@advisoryforum.in',

    // Allowed browser origins for form POSTs
    'allowed_origins' => [
        'https://advisoryforum.in',
        'https://www.advisoryforum.in',
        'http://127.0.0.1:5173',
        'http://localhost:5173',
        'http://127.0.0.1',
        'http://localhost',
    ],

    // Rate limiting (privacy-preserving hashed IP storage)
    'rate_limit_max' => 5,
    'rate_limit_window_seconds' => 3600,

    // Minimum seconds between form open/render timestamp and submit
    'min_submit_seconds' => 4,

    // Storage for rate-limit buckets (keep outside public_html when possible)
    'storage_path' => __DIR__ . '/../storage',
];
