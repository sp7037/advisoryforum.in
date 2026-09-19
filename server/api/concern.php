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

$submitterRows = [
    ['label' => 'Name', 'value' => $submitterName],
    ['label' => 'Email', 'value' => $email],
    ['label' => 'Mobile', 'value' => $mobile],
    ['label' => 'Identity Handling', 'value' => $identity],
];

$institutionRows = [
    ['label' => 'Name', 'value' => $institution],
    ['label' => 'Type', 'value' => $institutionType],
    ['label' => 'State', 'value' => $state],
    ['label' => 'District', 'value' => $district],
    ['label' => 'Programme', 'value' => $programme],
];

$supportingRows = [];
if ($dates !== '') {
    $supportingRows[] = ['label' => 'Relevant Dates', 'value' => $dates];
}
$supportingRows[] = ['label' => 'Already Contacted an Authority', 'value' => $contacted];
if ($authorityContacted !== '') {
    $supportingRows[] = ['label' => 'Authority Contacted', 'value' => $authorityContacted];
}
if ($referenceNumber !== '') {
    $supportingRows[] = ['label' => 'Reference / Complaint Number', 'value' => $referenceNumber];
}
if ($communicationDate !== '') {
    $supportingRows[] = ['label' => 'Date of Communication', 'value' => $communicationDate];
}
if ($evidenceClean !== []) {
    $supportingRows[] = ['label' => 'Evidence Indicated', 'value' => $evidenceText];
}

$desk = EmailTemplate::concernDeskNotice(
    $reference,
    $received,
    $nature,
    $regulator,
    $institution,
    $submitterRows,
    $institutionRows,
    $details,
    $supportingRows
);

$mailer = new Mailer($config);
$mailer->sendDeskNotice($desk['subject'], $desk['text'], $email, $submitterName, $desk['html']);

$ack = EmailTemplate::concernAcknowledgement(
    $submitterName,
    $reference,
    $nature,
    $institution,
    $state,
    $received
);
$mailer->sendAcknowledgement($email, $submitterName, $ack['subject'], $ack['text'], $ack['html']);

Response::success(
    ['reference' => $reference],
    'Your information has been received by the Institutional Compliance & Public Interest Desk. Where appropriate, the Forum may contact you for clarification or supporting information.'
);
