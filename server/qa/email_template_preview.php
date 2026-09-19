<?php

declare(strict_types=1);

/**
 * Local mail HTML preview — does NOT send email and does NOT load SMTP secrets.
 *
 * Usage (from server/):
 *   php qa/email_template_preview.php
 *
 * Writes preview HTML + text files under storage/mail-preview/
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use AdvisoryForum\EmailTemplate;

$outDir = dirname(__DIR__) . '/storage/mail-preview';
if (!is_dir($outDir) && !mkdir($outDir, 0755, true) && !is_dir($outDir)) {
    fwrite(STDERR, "Unable to create preview directory.\n");
    exit(1);
}

$xssName = 'Test <script>alert(1)</script> & "User"';
$xssMessage = "Line 1\n<script>alert('xss')</script>\n& more";

$contactAck = EmailTemplate::contactAcknowledgement(
    $xssName,
    'IAF-2026-PREVIEW01',
    'General Enquiry',
    '2026-09-18 10:30:00 UTC'
);

$contactDesk = EmailTemplate::contactDeskNotice(
    'IAF-2026-PREVIEW01',
    '2026-09-18 10:30:00 UTC',
    'General Enquiry',
    [
        ['label' => 'Name', 'value' => $xssName],
        ['label' => 'Email', 'value' => 'visitor@example.com'],
        ['label' => 'Mobile', 'value' => ''],
        ['label' => 'Organisation', 'value' => 'Example College'],
        ['label' => 'State', 'value' => 'Delhi'],
    ],
    $xssMessage
);

$concernAck = EmailTemplate::concernAcknowledgement(
    $xssName,
    'IAF-2026-PREVIEW02',
    'Faculty / Staffing',
    'Example Nursing College',
    'Maharashtra',
    '2026-09-18 10:35:00 UTC'
);

$concernDesk = EmailTemplate::concernDeskNotice(
    'IAF-2026-PREVIEW02',
    '2026-09-18 10:35:00 UTC',
    'Faculty / Staffing',
    'Indian Nursing Council (INC)',
    'Example Nursing College',
    [
        ['label' => 'Name', 'value' => $xssName],
        ['label' => 'Email', 'value' => 'visitor@example.com'],
        ['label' => 'Mobile', 'value' => ''],
        ['label' => 'Identity Handling', 'value' => 'Please handle my identity sensitively'],
    ],
    [
        ['label' => 'Name', 'value' => 'Example Nursing College'],
        ['label' => 'Type', 'value' => 'Nursing College'],
        ['label' => 'State', 'value' => 'Maharashtra'],
        ['label' => 'District', 'value' => 'Pune'],
        ['label' => 'Programme', 'value' => 'B.Sc Nursing'],
    ],
    $xssMessage,
    [
        ['label' => 'Already Contacted an Authority', 'value' => 'No'],
        ['label' => 'Evidence Indicated', 'value' => 'Official document; Photograph'],
    ]
);

// Rewrite CID to production URL for browser preview (no SMTP send).
$logoUrl = EmailTemplate::LOGO_URL;
$rewrite = static function (string $html) use ($logoUrl): string {
    return str_replace('cid:' . EmailTemplate::LOGO_CID, $logoUrl, $html);
};

$files = [
    'contact-ack.html' => $rewrite($contactAck['html']),
    'contact-ack.txt' => $contactAck['text'],
    'contact-desk.html' => $rewrite($contactDesk['html']),
    'contact-desk.txt' => $contactDesk['text'],
    'concern-ack.html' => $rewrite($concernAck['html']),
    'concern-ack.txt' => $concernAck['text'],
    'concern-desk.html' => $rewrite($concernDesk['html']),
    'concern-desk.txt' => $concernDesk['text'],
];

foreach ($files as $name => $content) {
    file_put_contents($outDir . DIRECTORY_SEPARATOR . $name, $content);
}

// Escape checks
$checks = [
    'contact-ack escapes script' => strpos($contactAck['html'], '<script>') === false
        && strpos($contactAck['html'], '&lt;script&gt;') !== false,
    'contact-desk escapes script' => strpos($contactDesk['html'], '<script>') === false
        && strpos($contactDesk['html'], '&lt;script&gt;') !== false,
    'concern-ack omits allegation body' => strpos($concernAck['html'], $xssMessage) === false
        && strpos($concernAck['text'], 'Faculty / Staffing') !== false,
    'alt bodies non-empty' => $contactAck['text'] !== '' && $concernAck['text'] !== ''
        && $contactDesk['text'] !== '' && $concernDesk['text'] !== '',
    'subjects' => $contactAck['subject'] === 'Acknowledgement of Enquiry | IAF-2026-PREVIEW01'
        && $concernAck['subject'] === 'Concern Submission Acknowledgement | IAF-2026-PREVIEW02',
    'logo path resolvable' => EmailTemplate::resolveLogoPath() !== null,
];

$failed = 0;
foreach ($checks as $label => $ok) {
    echo ($ok ? 'PASS' : 'FAIL') . "  {$label}\n";
    if (!$ok) {
        $failed++;
    }
}

echo "\nWrote previews to: {$outDir}\n";
echo "Subjects:\n";
echo "  Contact ACK:  {$contactAck['subject']}\n";
echo "  Contact Desk: {$contactDesk['subject']}\n";
echo "  Concern ACK:  {$concernAck['subject']}\n";
echo "  Concern Desk: {$concernDesk['subject']}\n";

exit($failed > 0 ? 1 : 0);
