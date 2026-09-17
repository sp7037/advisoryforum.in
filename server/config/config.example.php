<?php

/**
 * EXAMPLE configuration only — copy to config.php and fill secrets locally / on the server.
 *
 * Preferred production location (OUTSIDE the web document root), e.g.:
 *   /home/ACCOUNT/private/advisoryforum-config.php
 *
 * Then set AF_CONFIG_PATH in the environment, or edit Mailer.php bootstrap to require that path.
 *
 * NEVER commit config.php or a real Gmail App Password.
 */

return [
    // Gmail SMTP transport (not the public contact identity)
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 587,
    'smtp_encryption' => 'tls',
    'smtp_username' => 'secy.advisory@gmail.com',
    'smtp_password' => 'CHANGE_ME', // Gmail App Password — never commit the real value

    // Envelope From must match the authenticated SMTP account unless Send-As is verified
    'from_email' => 'secy.advisory@gmail.com',
    'from_name' => 'Indian Advisory Forum',

    // Public mailbox that receives submissions (displayed on the website)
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
