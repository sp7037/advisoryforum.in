<?php

declare(strict_types=1);

use AdvisoryForum\EmailTemplate;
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

$security = new FormSecurity($config, 'contact');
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

$submitterRows = [
    ['label' => 'Name', 'value' => $fullName],
    ['label' => 'Email', 'value' => $email],
    ['label' => 'Mobile', 'value' => $mobile],
    ['label' => 'Organisation', 'value' => $organisation],
    ['label' => 'State', 'value' => $state],
];

$desk = EmailTemplate::contactDeskNotice(
    $reference,
    $received,
    $enquiryType,
    $submitterRows,
    $message
);

$mailer = new Mailer($config);
$mailer->sendDeskNotice($desk['subject'], $desk['text'], $email, $fullName, $desk['html']);

$ack = EmailTemplate::contactAcknowledgement($fullName, $reference, $enquiryType, $received);
$mailer->sendAcknowledgement($email, $fullName, $ack['subject'], $ack['text'], $ack['html']);

Response::success(
    ['reference' => $reference],
    'Thank you. Your message has been received by the Institutional Compliance & Public Interest Desk.'
);
