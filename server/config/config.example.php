<?php

/**
 * EXAMPLE configuration only — copy to a private config file and fill secrets locally / on the server.
 *
 * Preferred production location (OUTSIDE the web document root), e.g.:
 *   /home/CPANEL_USERNAME/private/advisoryforum-config.php
 *
 * Then set AF_CONFIG_PATH to that path (deploy wrappers already support this).
 *
 * NEVER commit a real Gmail App Password.
 *
 * Public website contact identity remains secretary@advisoryforum.in.
 * Gmail (secy.advisory@gmail.com) is SMTP transport only for form mail.
 */

return [
    // Website form SMTP transport (Gmail) — not the public contact identity
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_encryption' => 'tls', // configurable; initial production: tls
    'smtp_username' => 'secy.advisory@gmail.com',
    'smtp_password' => 'CHANGE_ME', // Gmail App Password — never commit the real value

    // Envelope From must match the authenticated Gmail SMTP account
    'from_email' => 'secy.advisory@gmail.com',
    'from_name' => 'Indian Advisory Forum',

    // Desk recipient + public reply identity (website-facing)
    'recipient_email' => 'secretary@advisoryforum.in',
    'public_email' => 'secretary@advisoryforum.in',
    'public_contact_email' => 'secretary@advisoryforum.in', // alias of public_email

    // Allowed browser origins for form POSTs.
    // Production always also accepts https://advisoryforum.in and https://www.advisoryforum.in
    // even if this key is omitted from the private production config.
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

    // Minimum seconds between form open/render timestamp and submit (Unix seconds)
    'min_submit_seconds' => 4,

    // Maximum age of form_started_at before the visitor must refresh
    'max_form_age_seconds' => 86400,

    // Storage for rate-limit + security-log (keep outside public_html when possible)
    'storage_path' => __DIR__ . '/../storage',
];
