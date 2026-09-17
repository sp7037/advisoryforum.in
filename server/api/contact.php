<?php

declare(strict_types=1);

use AdvisoryForum\FormSecurity;
use AdvisoryForum\Mailer;
use AdvisoryForum\Response;

$serverRoot = getenv('AF_SERVER_ROOT') ?: dirname(__DIR__);
require $serverRoot . '/bootstrap.php';

header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$security = new FormSecurity($config);
$security->assertPost();
$security->assertOrigin();
$security->assertPayloadSize();
$security->enforceRateLimit('contact');

$data = $security->readJsonOrForm();
$security->checkHoneypot($data);
$security->checkTiming($data);

$enquiryTypes = [
    'General Enquiry',
    'Institutional Compliance',
    'Regulatory Information',
    'Institutional Support',
    'Public Interest',
    'Website / Correction',
    'Media / Research',
    'Other',
];

$fullName = $security->requireText((string) ($data['full_name'] ?? ''), 'Full name', 2, 120);
$email = $security->requireEmail((string) ($data['email'] ?? ''));
$mobile = $security->optionalText((string) ($data['mobile'] ?? ''), 30);
$organisation = $security->optionalText((string) ($data['organisation'] ?? ''), 200);
$state = $security->optionalText((string) ($data['state'] ?? ''), 100);
$enquiryType = $security->requireInList((string) ($data['enquiry_type'] ?? ''), $enquiryTypes, 'enquiry type');
$message = $security->requireText((string) ($data['message'] ?? ''), 'Message', 10, 5000, true);
$security->requireTrue($data['confirm_accuracy'] ?? false, 'Please confirm the accuracy declaration.');

$reference = $security->makeReference();
$received = gmdate('Y-m-d H:i:s') . ' UTC';

$deskBody = <<<TXT
--------------------------------------------------
INDIAN ADVISORY FORUM
CONTACT ENQUIRY
--------------------------------------------------

Received: {$received}
Reference ID: {$reference}

ENQUIRY
Type: {$enquiryType}

SUBMITTER
Name: {$fullName}
Email: {$email}
Mobile: {$mobile}
Organisation / Institution: {$organisation}
State: {$state}

MESSAGE
{$message}

--------------------------------------------------
Public contact identity: secretary@advisoryforum.in
SMTP transport: domain mailbox (mail.advisoryforum.in — see private server config)
--------------------------------------------------
TXT;

$subject = '[ADVISORY FORUM - CONTACT] ' . $enquiryType . ' - ' . $fullName . ' [' . $reference . ']';

$mailer = new Mailer($config);
$mailer->sendDeskNotice($subject, $deskBody, $email, $fullName);

$ackName = $fullName !== '' ? $fullName : 'Colleague';
$ackBody = <<<TXT
Dear {$ackName},

Thank you for contacting the Indian Advisory Forum for Legal & Institutional Compliance.

Your submission has been received.

Reference:
{$reference}

This acknowledgement confirms receipt only. It does not indicate that the information has been verified or that regulatory action will follow.

Regards,

Institutional Compliance & Public Interest Desk
Indian Advisory Forum for Legal & Institutional Compliance
secretary@advisoryforum.in
https://advisoryforum.in
TXT;

$mailer->sendAcknowledgement($email, $fullName, 'Acknowledgement - Indian Advisory Forum', $ackBody);

Response::success(
    ['reference' => $reference],
    'Thank you. Your message has been received by the Institutional Compliance & Public Interest Desk.'
);
