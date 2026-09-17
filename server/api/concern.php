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

$security = new FormSecurity($config, 'concern');
$security->assertPost();
$security->assertOrigin();
$security->assertPayloadSize(120000);
$security->enforceRateLimit('concern');

$data = $security->readJsonOrForm();
$security->checkHoneypot($data);
$security->checkTiming($data);

$regulators = [
    'Indian Nursing Council (INC)',
    'National Medical Commission (NMC)',
    'Pharmacy Council of India (PCI)',
    'Bar Council of India (BCI)',
    'AICTE',
    'NCTE',
    'CBSE',
    'NCISM',
    'NCH',
    'State Government / Department',
    'State Council',
    'University / Affiliating Body',
    'Other',
];

$concernNatures = [
    'Building / Campus',
    'Land / Ownership / Possession',
    'Faculty / Staffing',
    'Hospital / Clinical Facility',
    'Laboratory / Infrastructure',
    'Inspection / Verification',
    'Affiliation / Recognition',
    'Documentation / Certificate',
    'Student Welfare / Safety',
    'Governance / Institutional Integrity',
    'Other',
];

$evidenceOptions = [
    'Official document',
    'Photograph',
    'Video',
    'Geo-location information',
    'Official correspondence',
    'Registration record',
    'Public record',
    'Other',
    'No supporting material presently',
];

$name = $security->optionalText((string) ($data['name'] ?? ''), 120);
$email = $security->requireEmail((string) ($data['email'] ?? ''));
$mobile = $security->optionalText((string) ($data['mobile'] ?? ''), 30);
$institution = $security->requireText((string) ($data['institution_name'] ?? ''), 'Institution name', 2, 200);
$institutionType = $security->optionalText((string) ($data['institution_type'] ?? ''), 120);
$state = $security->requireText((string) ($data['state'] ?? ''), 'State', 2, 100);
$district = $security->optionalText((string) ($data['district'] ?? ''), 100);
$regulator = $security->requireInList((string) ($data['regulatory_authority'] ?? ''), $regulators, 'regulatory authority');
$programme = $security->optionalText((string) ($data['programme'] ?? ''), 200);
$nature = $security->requireInList((string) ($data['nature_of_concern'] ?? ''), $concernNatures, 'nature of concern');
$details = $security->requireText((string) ($data['concern_details'] ?? ''), 'Concern details', 20, 8000, true);
$dates = $security->optionalText((string) ($data['relevant_dates'] ?? ''), 500, true);

$contacted = $security->requireInList((string) ($data['already_contacted'] ?? ''), ['Yes', 'No'], 'prior contact answer');
$authorityContacted = $security->optionalText((string) ($data['authority_contacted'] ?? ''), 200);
$referenceNumber = $security->optionalText((string) ($data['complaint_reference'] ?? ''), 120);
$communicationDate = $security->optionalText((string) ($data['communication_date'] ?? ''), 80);

$evidence = $data['evidence'] ?? [];
if (!is_array($evidence)) {
    $evidence = [];
}
$evidenceClean = [];
foreach ($evidence as $item) {
    $item = $security->cleanText((string) $item, 80);
    if (in_array($item, $evidenceOptions, true)) {
        $evidenceClean[] = $item;
    }
}
$evidenceText = $evidenceClean === [] ? 'Not indicated' : implode('; ', $evidenceClean);

$identity = $security->requireInList(
    (string) ($data['identity_handling'] ?? ''),
    ['I am comfortable being contacted normally', 'Please handle my identity sensitively'],
    'identity handling preference'
);

$security->requireTrue($data['confirm_accuracy'] ?? false, 'Please confirm accuracy of the information.');
$security->requireTrue($data['confirm_lawful'] ?? false, 'Please confirm that information was not obtained unlawfully.');
$security->requireTrue($data['confirm_no_guarantee'] ?? false, 'Please confirm that you understand submission does not guarantee action.');

if ($contacted === 'Yes') {
    if ($authorityContacted === '') {
        Response::error('Please indicate which authority was contacted.', 422, 'required');
    }
}

$reference = $security->makeReference();
$received = gmdate('Y-m-d H:i:s') . ' UTC';
$submitterName = $name !== '' ? $name : 'Not provided';

$deskBody = <<<TXT
--------------------------------------------------
INDIAN ADVISORY FORUM
PUBLIC INTEREST CONCERN
--------------------------------------------------

Received: {$received}
Reference ID: {$reference}

INSTITUTION
Name: {$institution}
Type: {$institutionType}
State: {$state}
District: {$district}
Programme: {$programme}

REGULATORY CONTEXT
Authority: {$regulator}
Concern Category: {$nature}

INFORMATION SUBMITTED
{$details}

RELEVANT DATES
{$dates}

SUBMITTER
Name: {$submitterName}
Email: {$email}
Mobile: {$mobile}
Identity Handling: {$identity}

PRIOR COMMUNICATION
Already contacted an authority: {$contacted}
Authority Contacted: {$authorityContacted}
Reference / Complaint Number: {$referenceNumber}
Date of Communication: {$communicationDate}

EVIDENCE INDICATED
{$evidenceText}

NOTE
Document upload is not enabled on this form. Supporting material may be requested by email where appropriate.

--------------------------------------------------
Public contact identity: secretary@advisoryforum.in
This is information for independent review. It is not a verified finding or regulatory decision.
--------------------------------------------------
TXT;

$subject = '[PUBLIC INTEREST CONCERN] ' . $regulator . ' - ' . $institution . ' [' . $reference . ']';

$mailer = new Mailer($config);
$mailer->sendDeskNotice($subject, $deskBody, $email, $submitterName);

$ackName = $name !== '' ? $name : 'Colleague';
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

$mailer->sendAcknowledgement(
    $email,
    $submitterName,
    'Public Interest Information Received - ' . $reference,
    $ackBody
);

Response::success(
    ['reference' => $reference],
    'Your information has been received by the Institutional Compliance & Public Interest Desk. Where appropriate, the Forum may contact you for clarification or supporting information.'
);
