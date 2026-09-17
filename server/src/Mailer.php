<?php

declare(strict_types=1);

namespace AdvisoryForum;

use PHPMailer\PHPMailer\Exception as MailException;
use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $password = (string) ($config['smtp_password'] ?? '');
        $port = (int) ($config['smtp_port'] ?? 0);
        $enc = strtolower(trim((string) ($config['smtp_encryption'] ?? '')));
        $host = trim((string) ($config['smtp_host'] ?? ''));
        $user = trim((string) ($config['smtp_username'] ?? ''));
        $from = trim((string) ($config['from_email'] ?? ''));

        $incomplete = $password === ''
            || $password === 'CHANGE_ME'
            || $host === ''
            || $user === ''
            || $from === ''
            || $port <= 0
            || $enc === ''
            || $enc === 'set_from_cpanel';

        if ($incomplete) {
            Response::error('Mail service is not configured.', 503, 'config');
        }
    }

    public static function loadConfig(): array
    {
        $envPath = getenv('AF_CONFIG_PATH') ?: ($_SERVER['AF_CONFIG_PATH'] ?? '');
        if (is_string($envPath) && $envPath !== '' && is_file($envPath)) {
            $cfg = require $envPath;
            if (!is_array($cfg)) {
                Response::error('Mail service is not configured.', 503, 'config');
            }
            return $cfg;
        }

        $local = dirname(__DIR__) . '/config/config.php';
        if (is_file($local)) {
            $cfg = require $local;
            if (!is_array($cfg)) {
                Response::error('Mail service is not configured.', 503, 'config');
            }
            return $cfg;
        }

        Response::error('Mail service is not configured.', 503, 'config');
    }

    private function client(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0; // never enable debug in production (avoids credential leakage)
        $mail->Host = (string) $this->config['smtp_host'];
        $mail->Port = (int) $this->config['smtp_port'];
        $mail->SMTPAuth = true;
        $mail->Username = (string) $this->config['smtp_username'];
        $mail->Password = (string) $this->config['smtp_password'];
        $enc = strtolower(trim((string) ($this->config['smtp_encryption'] ?? '')));
        if ($enc === 'tls' || $enc === 'starttls') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        } elseif ($enc === 'ssl' || $enc === 'smtps') {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        } else {
            Response::error('Mail service is not configured.', 503, 'config');
        }
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(
            (string) $this->config['from_email'],
            (string) $this->config['from_name']
        );
        return $mail;
    }

    public function sendDeskNotice(
        string $subject,
        string $body,
        string $replyToEmail,
        string $replyToName = ''
    ): void {
        try {
            $mail = $this->client();
            $mail->addAddress((string) $this->config['recipient_email']);
            if ($replyToEmail !== '') {
                $mail->addReplyTo($replyToEmail, $replyToName);
            }
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false);
            $mail->send();
        } catch (MailException $e) {
            error_log('AdvisoryForum mail desk failure: ' . $e->getMessage());
            Response::error('Unable to send your message at this time. Please try again later.', 502, 'MAIL_FAILURE');
        }
    }

    public function sendAcknowledgement(
        string $toEmail,
        string $toName,
        string $subject,
        string $body
    ): void {
        try {
            $mail = $this->client();
            $mail->addAddress($toEmail, $toName);
            $mail->addReplyTo(
                (string) ($this->config['public_email']
                    ?? $this->config['public_contact_email']
                    ?? $this->config['recipient_email']),
                'Indian Advisory Forum'
            );
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->isHTML(false);
            $mail->send();
        } catch (MailException $e) {
            // Desk mail already succeeded; do not fail the submission for ACK issues
            error_log('AdvisoryForum acknowledgement failure: ' . $e->getMessage());
        }
    }
}
