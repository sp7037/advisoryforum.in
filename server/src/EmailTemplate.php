<?php

declare(strict_types=1);

namespace AdvisoryForum;

/**
 * Institutional HTML + plain-text email bodies for form mail.
 * Compatible with common clients (table layout, inline CSS, no external fonts/JS).
 */
final class EmailTemplate
{
    public const LOGO_CID = 'af-logo';
    public const LOGO_URL = 'https://advisoryforum.in/assets/advisory-forum-logo.png';
    public const SITE_URL = 'https://advisoryforum.in';
    public const PUBLIC_EMAIL = 'secretary@advisoryforum.in';

    private const NAVY = '#082B5C';
    private const GOLD = '#C89A32';
    private const TEXT = '#202632';
    private const MUTED = '#687180';
    private const BORDER = '#D9DEE7';
    private const BG = '#F4F6F9';
    private const PAPER = '#FFFFFF';

    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * @param array{label:string,value:string}[] $rows
     */
    public static function contactAcknowledgement(
        string $fullName,
        string $reference,
        string $enquiryType,
        string $received
    ): array {
        $name = $fullName !== '' ? $fullName : 'Colleague';
        $subject = 'Acknowledgement of Enquiry | ' . $reference;

        $rows = [
            ['label' => 'Reference ID', 'value' => $reference],
            ['label' => 'Enquiry Type', 'value' => $enquiryType],
            ['label' => 'Received', 'value' => $received],
        ];

        $htmlInner = self::p('Dear ' . self::escape($name) . ',')
            . self::p('Thank you for contacting the Indian Advisory Forum for Legal &amp; Institutional Compliance.')
            . self::p('We acknowledge receipt of your enquiry.')
            . self::sectionHeading('Reference details')
            . self::renderReferencePanel($reference)
            . self::renderDetailRows($rows, false)
            . self::sectionHeading('What happens next')
            . self::p('Your submission has been forwarded to the appropriate desk for review. Where the matter requires a response or additional information, communication may be made using the contact details provided in your submission.')
            . self::p('Please retain the reference ID for any future correspondence concerning this submission.')
            . self::renderNote(
                'This acknowledgement confirms receipt of the submission only. It does not constitute verification of the information submitted, acceptance of any legal position, initiation of a statutory proceeding, or assurance that regulatory or other action will follow.'
            )
            . self::closingBlock();

        $text = self::plainLines([
            'Dear ' . $name . ',',
            '',
            'Thank you for contacting the Indian Advisory Forum for Legal & Institutional Compliance.',
            '',
            'We acknowledge receipt of your enquiry.',
            '',
            'REFERENCE DETAILS',
            'Reference ID: ' . $reference,
            'Enquiry Type: ' . $enquiryType,
            'Received: ' . $received,
            '',
            'WHAT HAPPENS NEXT',
            'Your submission has been forwarded to the appropriate desk for review. Where the matter requires a response or additional information, communication may be made using the contact details provided in your submission.',
            '',
            'Please retain the reference ID for any future correspondence concerning this submission.',
            '',
            'IMPORTANT NOTE',
            'This acknowledgement confirms receipt of the submission only. It does not constitute verification of the information submitted, acceptance of any legal position, initiation of a statutory proceeding, or assurance that regulatory or other action will follow.',
            '',
            'Regards,',
            '',
            'Institutional Compliance & Public Interest Desk',
            'Indian Advisory Forum',
            'for Legal & Institutional Compliance',
            '',
            self::PUBLIC_EMAIL,
            self::SITE_URL,
            '',
            'This is an automated acknowledgement generated in response to a submission made through advisoryforum.in. Please retain the reference ID for future correspondence.',
        ]);

        return [
            'subject' => $subject,
            'html' => self::buildInstitutionalEmail('Enquiry acknowledgement', $htmlInner),
            'text' => $text,
        ];
    }

    /**
     * @param array{label:string,value:string}[] $metaRows non-sensitive metadata only
     */
    public static function concernAcknowledgement(
        string $submitterName,
        string $reference,
        string $nature,
        string $institution,
        string $state,
        string $received
    ): array {
        $name = $submitterName !== '' && $submitterName !== 'Not provided' ? $submitterName : 'Colleague';
        $subject = 'Concern Submission Acknowledgement | ' . $reference;

        $rows = [
            ['label' => 'Reference ID', 'value' => $reference],
            ['label' => 'Nature of Concern', 'value' => $nature],
        ];
        if (trim($institution) !== '') {
            $rows[] = ['label' => 'Institution / Organisation', 'value' => $institution];
        }
        if (trim($state) !== '') {
            $rows[] = ['label' => 'State', 'value' => $state];
        }
        $rows[] = ['label' => 'Date Received', 'value' => $received];

        $htmlInner = self::p('Dear ' . self::escape($name) . ',')
            . self::p('Thank you for submitting information to the Indian Advisory Forum for Legal &amp; Institutional Compliance.')
            . self::p('Your concern has been received and recorded under the following reference:')
            . self::renderReferencePanel($reference)
            . self::sectionHeading('Submission summary')
            . self::renderDetailRows($rows, false)
            . self::sectionHeading('Review process')
            . self::p('The submission may be reviewed for relevance, completeness and available supporting information. Where clarification or additional material is considered necessary, the Forum may contact the submitter using the details provided.')
            . self::p('Please retain the reference ID and quote it in any subsequent correspondence.')
            . self::renderNote(
                'Receipt of a concern does not mean that the allegations or information have been verified. Submission to the Forum does not itself create a statutory complaint proceeding, regulatory case, advocate-client relationship, or guarantee referral, investigation or regulatory action.'
            )
            . self::closingBlock();

        $textLines = [
            'Dear ' . $name . ',',
            '',
            'Thank you for submitting information to the Indian Advisory Forum for Legal & Institutional Compliance.',
            '',
            'Your concern has been received and recorded under the following reference:',
            $reference,
            '',
            'SUBMISSION SUMMARY',
            'Reference ID: ' . $reference,
            'Nature of Concern: ' . $nature,
        ];
        if (trim($institution) !== '') {
            $textLines[] = 'Institution / Organisation: ' . $institution;
        }
        if (trim($state) !== '') {
            $textLines[] = 'State: ' . $state;
        }
        $textLines = array_merge($textLines, [
            'Date Received: ' . $received,
            '',
            'REVIEW PROCESS',
            'The submission may be reviewed for relevance, completeness and available supporting information. Where clarification or additional material is considered necessary, the Forum may contact the submitter using the details provided.',
            '',
            'Please retain the reference ID and quote it in any subsequent correspondence.',
            '',
            'IMPORTANT',
            'Receipt of a concern does not mean that the allegations or information have been verified. Submission to the Forum does not itself create a statutory complaint proceeding, regulatory case, advocate-client relationship, or guarantee referral, investigation or regulatory action.',
            '',
            'Regards,',
            '',
            'Institutional Compliance & Public Interest Desk',
            'Indian Advisory Forum',
            'for Legal & Institutional Compliance',
            '',
            self::PUBLIC_EMAIL,
            self::SITE_URL,
            '',
            'This is an automated acknowledgement generated in response to a submission made through advisoryforum.in. Please retain the reference ID for future correspondence.',
        ]);

        return [
            'subject' => $subject,
            'html' => self::buildInstitutionalEmail('Concern submission acknowledgement', $htmlInner),
            'text' => self::plainLines($textLines),
        ];
    }

    /**
     * @param array{label:string,value:string}[] $submitterRows
     */
    public static function contactDeskNotice(
        string $reference,
        string $received,
        string $enquiryType,
        array $submitterRows,
        string $message
    ): array {
        $subject = '[ADVISORY FORUM - CONTACT] ' . $enquiryType . ' - '
            . self::firstNonEmpty($submitterRows, 'Name', 'Submitter') . ' [' . $reference . ']';

        $htmlInner = self::adminBanner('Contact enquiry')
            . self::renderDetailRows([
                ['label' => 'Reference', 'value' => $reference],
                ['label' => 'Received', 'value' => $received],
                ['label' => 'Enquiry Type', 'value' => $enquiryType],
            ])
            . self::sectionHeading('Submitter')
            . self::renderDetailRows($submitterRows)
            . self::sectionHeading('Message')
            . self::preBlock($message)
            . self::renderNote(
                'This message contains submitted information for desk review. It is not a verified finding or regulatory decision.'
            );

        $text = self::plainLines([
            'INDIAN ADVISORY FORUM',
            'CONTACT ENQUIRY',
            '',
            'Reference: ' . $reference,
            'Received: ' . $received,
            'Enquiry Type: ' . $enquiryType,
            '',
            'SUBMITTER',
            ...self::plainRows($submitterRows),
            '',
            'MESSAGE',
            $message,
            '',
            'NOTE',
            'This message contains submitted information for desk review. It is not a verified finding or regulatory decision.',
            '',
            'Public contact: ' . self::PUBLIC_EMAIL,
        ]);

        return [
            'subject' => $subject,
            'html' => self::buildInstitutionalEmail('Contact enquiry — desk notice', $htmlInner, false),
            'text' => $text,
        ];
    }

    /**
     * @param array{label:string,value:string}[] $submitterRows
     * @param array{label:string,value:string}[] $institutionRows
     * @param array{label:string,value:string}[] $supportingRows only fields actually supplied
     */
    public static function concernDeskNotice(
        string $reference,
        string $received,
        string $nature,
        string $regulator,
        string $institution,
        array $submitterRows,
        array $institutionRows,
        string $details,
        array $supportingRows
    ): array {
        $subject = '[PUBLIC INTEREST CONCERN] ' . $regulator . ' - ' . $institution . ' [' . $reference . ']';

        $htmlInner = self::adminBanner('Concern / public interest submission')
            . self::renderDetailRows([
                ['label' => 'Reference', 'value' => $reference],
                ['label' => 'Received', 'value' => $received],
                ['label' => 'Nature of Concern', 'value' => $nature],
                ['label' => 'Regulatory Authority', 'value' => $regulator],
            ])
            . self::sectionHeading('Submitter')
            . self::renderDetailRows($submitterRows)
            . self::sectionHeading('Institution / subject of concern')
            . self::renderDetailRows($institutionRows)
            . self::sectionHeading('Submitted information')
            . self::preBlock($details);

        if ($supportingRows !== []) {
            $htmlInner .= self::sectionHeading('Supporting information')
                . self::renderDetailRows($supportingRows);
        }

        $htmlInner .= self::renderNote(
            'This message contains submitted information for independent review. It is not a verified finding or regulatory decision. Document upload is not enabled on this form; supporting material may be requested by email where appropriate.'
        );

        $textLines = [
            'INDIAN ADVISORY FORUM',
            'CONCERN / PUBLIC INTEREST SUBMISSION',
            '',
            'Reference: ' . $reference,
            'Received: ' . $received,
            'Nature of Concern: ' . $nature,
            'Regulatory Authority: ' . $regulator,
            '',
            'SUBMITTER',
            ...self::plainRows($submitterRows),
            '',
            'INSTITUTION / SUBJECT OF CONCERN',
            ...self::plainRows($institutionRows),
            '',
            'SUBMITTED INFORMATION',
            $details,
        ];
        if ($supportingRows !== []) {
            $textLines[] = '';
            $textLines[] = 'SUPPORTING INFORMATION';
            $textLines = array_merge($textLines, self::plainRows($supportingRows));
        }
        $textLines = array_merge($textLines, [
            '',
            'NOTE',
            'This message contains submitted information for independent review. It is not a verified finding or regulatory decision.',
            'Document upload is not enabled on this form; supporting material may be requested by email where appropriate.',
            '',
            'Public contact: ' . self::PUBLIC_EMAIL,
        ]);

        return [
            'subject' => $subject,
            'html' => self::buildInstitutionalEmail('Concern submission — desk notice', $htmlInner, false),
            'text' => self::plainLines($textLines),
        ];
    }

    public static function buildInstitutionalEmail(
        string $preheader,
        string $innerHtml,
        bool $acknowledgementFooter = true,
        ?string $logoSrc = null
    ): string {
        $navy = self::NAVY;
        $gold = self::GOLD;
        $bg = self::BG;
        $paper = self::PAPER;
        $text = self::TEXT;
        $muted = self::MUTED;
        $border = self::BORDER;
        $pre = self::escape($preheader);
        $header = self::renderEmailHeader($logoSrc);
        $footer = $acknowledgementFooter
            ? self::acknowledgementFooterHtml()
            : self::deskFooterHtml();

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>{$pre}</title>
</head>
<body style="margin:0;padding:0;background-color:{$bg};-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
<div style="display:none;font-size:1px;line-height:1px;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;">{$pre}</div>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color:{$bg};border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;">
  <tr>
    <td align="center" style="padding:24px 12px;">
      <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="640" style="width:100%;max-width:640px;background-color:{$paper};border:1px solid {$border};border-collapse:collapse;">
        <tr>
          <td style="padding:28px 28px 18px 28px;border-bottom:2px solid {$gold};">
            {$header}
          </td>
        </tr>
        <tr>
          <td style="padding:28px 28px 8px 28px;font-family:Georgia,'Times New Roman',Times,serif;font-size:15px;line-height:1.6;color:{$text};">
            {$innerHtml}
          </td>
        </tr>
        <tr>
          <td style="padding:8px 28px 28px 28px;border-top:1px solid {$border};font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.55;color:{$muted};">
            {$footer}
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
HTML;
    }

    public static function renderEmailHeader(?string $logoSrc = null): string
    {
        $navy = self::NAVY;
        $muted = self::MUTED;
        $src = self::escape($logoSrc ?: ('cid:' . self::LOGO_CID));

        return <<<HTML
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border-collapse:collapse;">
  <tr>
    <td width="72" valign="middle" style="width:72px;padding:0 16px 0 0;">
      <img src="{$src}" width="60" height="60" alt="Indian Advisory Forum emblem" style="display:block;width:60px;height:auto;border:0;outline:none;text-decoration:none;" />
    </td>
    <td valign="middle" style="padding:0;">
      <div style="font-family:Georgia,'Times New Roman',Times,serif;font-size:18px;line-height:1.25;color:{$navy};font-weight:bold;">
        Indian Advisory Forum
      </div>
      <div style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.35;color:{$muted};margin-top:4px;">
        for Legal &amp; Institutional Compliance
      </div>
    </td>
  </tr>
</table>
HTML;
    }

    public static function renderReferencePanel(string $reference): string
    {
        $navy = self::NAVY;
        $gold = self::GOLD;
        $border = self::BORDER;
        $ref = self::escape($reference);

        return <<<HTML
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:18px 0;border-collapse:collapse;">
  <tr>
    <td style="border:1px solid {$border};border-left:4px solid {$gold};background-color:#FAFBFC;padding:16px 18px;">
      <div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:0.06em;text-transform:uppercase;color:{$navy};margin-bottom:6px;">Reference ID</div>
      <div style="font-family:Consolas,'Courier New',monospace;font-size:18px;line-height:1.3;color:{$navy};font-weight:bold;">{$ref}</div>
    </td>
  </tr>
</table>
HTML;
    }

    /**
     * @param array{label:string,value:string}[] $rows
     */
    public static function renderDetailRows(array $rows, bool $includeEmpty = true): string
    {
        $navy = self::NAVY;
        $text = self::TEXT;
        $border = self::BORDER;
        $html = '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:0 0 18px 0;border-collapse:collapse;">';

        foreach ($rows as $row) {
            $label = (string) ($row['label'] ?? '');
            $value = (string) ($row['value'] ?? '');
            if (!$includeEmpty && trim($value) === '') {
                continue;
            }
            if (trim($value) === '') {
                $value = '—';
            }
            $html .= '<tr>'
                . '<td valign="top" style="width:38%;padding:8px 12px 8px 0;border-bottom:1px solid ' . $border . ';font-family:Arial,Helvetica,sans-serif;font-size:13px;color:' . $navy . ';font-weight:bold;">'
                . self::escape($label)
                . '</td>'
                . '<td valign="top" style="padding:8px 0;border-bottom:1px solid ' . $border . ';font-family:Arial,Helvetica,sans-serif;font-size:14px;color:' . $text . ';">'
                . nl2br(self::escape($value))
                . '</td>'
                . '</tr>';
        }

        return $html . '</table>';
    }

    public static function resolveLogoPath(?string $configuredPath = null): ?string
    {
        $candidates = [];
        if (is_string($configuredPath) && $configuredPath !== '') {
            $candidates[] = $configuredPath;
        }
        // Prefer the email-sized asset for CID embedding (keeps messages small).
        $candidates[] = dirname(__DIR__) . '/assets/advisory-forum-logo-email.png';
        $candidates[] = dirname(__DIR__) . '/assets/advisory-forum-logo.png';

        foreach ($candidates as $path) {
            if (is_string($path) && is_file($path) && is_readable($path)) {
                return $path;
            }
        }

        return null;
    }

    private static function sectionHeading(string $title): string
    {
        $navy = self::NAVY;
        $gold = self::GOLD;

        return '<h2 style="margin:22px 0 10px 0;padding:0 0 6px 0;border-bottom:1px solid ' . $gold . ';font-family:Arial,Helvetica,sans-serif;font-size:13px;letter-spacing:0.05em;text-transform:uppercase;color:' . $navy . ';font-weight:bold;">'
            . self::escape($title)
            . '</h2>';
    }

    private static function p(string $htmlAlreadySafeOrMixed): string
    {
        $text = self::TEXT;

        return '<p style="margin:0 0 14px 0;font-family:Georgia,\'Times New Roman\',Times,serif;font-size:15px;line-height:1.65;color:' . $text . ';">'
            . $htmlAlreadySafeOrMixed
            . '</p>';
    }

    private static function preBlock(string $value): string
    {
        $text = self::TEXT;
        $border = self::BORDER;

        return '<div style="margin:0 0 18px 0;padding:14px 16px;border:1px solid ' . $border . ';background-color:#FAFBFC;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.6;color:' . $text . ';white-space:pre-wrap;word-wrap:break-word;">'
            . nl2br(self::escape($value))
            . '</div>';
    }

    private static function renderNote(string $text): string
    {
        $navy = self::NAVY;
        $border = self::BORDER;
        $muted = self::MUTED;

        return '<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin:20px 0 8px 0;border-collapse:collapse;">'
            . '<tr><td style="border:1px solid ' . $border . ';background-color:#F7F8FA;padding:14px 16px;">'
            . '<div style="font-family:Arial,Helvetica,sans-serif;font-size:11px;letter-spacing:0.06em;text-transform:uppercase;color:' . $navy . ';margin-bottom:6px;">Important</div>'
            . '<div style="font-family:Arial,Helvetica,sans-serif;font-size:13px;line-height:1.55;color:' . $muted . ';">'
            . self::escape($text)
            . '</div></td></tr></table>';
    }

    private static function closingBlock(): string
    {
        $navy = self::NAVY;
        $muted = self::MUTED;

        return '<p style="margin:22px 0 0 0;font-family:Georgia,\'Times New Roman\',Times,serif;font-size:15px;line-height:1.6;color:' . $navy . ';">Regards,</p>'
            . '<p style="margin:10px 0 0 0;font-family:Arial,Helvetica,sans-serif;font-size:14px;line-height:1.55;color:' . $navy . ';">'
            . '<strong>Institutional Compliance &amp; Public Interest Desk</strong><br />'
            . 'Indian Advisory Forum<br />'
            . '<span style="color:' . $muted . ';">for Legal &amp; Institutional Compliance</span><br /><br />'
            . '<a href="mailto:' . self::PUBLIC_EMAIL . '" style="color:' . $navy . ';text-decoration:none;">' . self::PUBLIC_EMAIL . '</a><br />'
            . '<a href="' . self::SITE_URL . '" style="color:' . $navy . ';text-decoration:none;">advisoryforum.in</a>'
            . '</p>';
    }

    private static function acknowledgementFooterHtml(): string
    {
        $navy = self::NAVY;
        $muted = self::MUTED;

        return '<div style="color:' . $navy . ';font-weight:bold;margin-bottom:4px;">Indian Advisory Forum</div>'
            . '<div style="margin-bottom:10px;">for Legal &amp; Institutional Compliance</div>'
            . '<div style="margin-bottom:10px;">Institutional Compliance &amp; Public Interest Desk</div>'
            . '<div><a href="mailto:' . self::PUBLIC_EMAIL . '" style="color:' . $muted . ';text-decoration:none;">' . self::PUBLIC_EMAIL . '</a></div>'
            . '<div style="margin-bottom:12px;"><a href="' . self::SITE_URL . '" style="color:' . $muted . ';text-decoration:none;">' . self::SITE_URL . '</a></div>'
            . '<div style="font-size:11px;color:' . $muted . ';">This is an automated acknowledgement generated in response to a submission made through advisoryforum.in. Please retain the reference ID for future correspondence.</div>';
    }

    private static function deskFooterHtml(): string
    {
        $muted = self::MUTED;

        return '<div>Indian Advisory Forum — Institutional Compliance &amp; Public Interest Desk</div>'
            . '<div style="margin-top:6px;"><a href="mailto:' . self::PUBLIC_EMAIL . '" style="color:' . $muted . ';text-decoration:none;">' . self::PUBLIC_EMAIL . '</a>'
            . ' · <a href="' . self::SITE_URL . '" style="color:' . $muted . ';text-decoration:none;">' . self::SITE_URL . '</a></div>'
            . '<div style="margin-top:10px;font-size:11px;">Internal desk notification — submitted information only.</div>';
    }

    private static function adminBanner(string $title): string
    {
        $navy = self::NAVY;
        $gold = self::GOLD;

        return '<div style="margin:0 0 18px 0;padding:10px 0 12px 0;border-bottom:2px solid ' . $gold . ';font-family:Arial,Helvetica,sans-serif;font-size:16px;letter-spacing:0.04em;text-transform:uppercase;color:' . $navy . ';font-weight:bold;">'
            . self::escape($title)
            . '</div>';
    }

    /**
     * @param string[] $lines
     */
    private static function plainLines(array $lines): string
    {
        return implode("\n", $lines);
    }

    /**
     * @param array{label:string,value:string}[] $rows
     * @return string[]
     */
    private static function plainRows(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $label = (string) ($row['label'] ?? '');
            $value = (string) ($row['value'] ?? '');
            if (trim($value) === '') {
                $value = '—';
            }
            $out[] = $label . ': ' . $value;
        }
        return $out;
    }

    /**
     * @param array{label:string,value:string}[] $rows
     */
    private static function firstNonEmpty(array $rows, string $label, string $fallback): string
    {
        foreach ($rows as $row) {
            if (($row['label'] ?? '') === $label && trim((string) ($row['value'] ?? '')) !== '') {
                return (string) $row['value'];
            }
        }
        return $fallback;
    }
}
