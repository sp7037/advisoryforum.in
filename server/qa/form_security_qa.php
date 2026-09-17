<?php
/**
 * Local FormSecurity QA — no SMTP credentials required.
 * Run: php server/qa/form_security_qa.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$autoload = str_replace('\\', '/', $root . '/vendor/autoload.php');
require $autoload;

use AdvisoryForum\FormSecurity;

$pass = 0;
$fail = 0;

function expect(bool $ok, string $label): void
{
    global $pass, $fail;
    if ($ok) {
        echo "PASS  $label\n";
        $pass++;
    } else {
        echo "FAIL  $label\n";
        $fail++;
    }
}

function runCase(string $code): string
{
    $tmp = tempnam(sys_get_temp_dir(), 'afq');
    file_put_contents($tmp, $code);
    $out = shell_exec('php ' . escapeshellarg($tmp) . ' 2>&1') ?? '';
    @unlink($tmp);
    return $out;
}

$config = [
    'allowed_origins' => ['https://advisoryforum.in'],
    'rate_limit_max' => 5,
    'rate_limit_window_seconds' => 3600,
    'min_submit_seconds' => 4,
    'storage_path' => sys_get_temp_dir() . '/af-qa-' . getmypid(),
];
$sec = new FormSecurity($config);

expect($sec->requireEmail('visitor@example.com') === 'visitor@example.com', 'valid email accepted');
$ref = $sec->makeReference();
expect((bool) preg_match('/^IAF-\d{4}-[A-F0-9]{8}$/', $ref), "reference format ($ref)");
expect(str_contains($sec->requireText("Line one\nLine two", 'Message', 5, 5000, true), "\n"), 'multiline message allowed');
expect($sec->optionalText('  Alice  ', 120) === 'Alice', 'trim works');
expect($sec->plain('<script>x</script>') === '&lt;script&gt;x&lt;/script&gt;', 'HTML escaped for display helpers');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq2','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->optionalText("x\\r\\nBcc: a@b.c", 100, false);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'Invalid input') || str_contains($out, '"ok":false'), 'newline header injection blocked');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq3','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->requireEmail('not-an-email');
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'valid email') || str_contains($out, '"ok":false'), 'invalid email blocked');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq4','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->checkTiming(['form_started_at' => time()]);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'moment') || str_contains($out, '"ok":false'), 'min timing enforced');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq5','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->checkHoneypot(['website' => 'http://spam.example']);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, '"ok":true') && str_contains($out, 'reference'), 'honeypot returns fake success');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq6','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->requireText("Cc: evil@x.com\nbody text here", 'Message', 5, 5000, true);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'Invalid input') || str_contains($out, '"ok":false'), 'Cc: line in body blocked');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\Mailer;
new Mailer(['smtp_password'=>'CHANGE_ME','smtp_host'=>'smtp.gmail.com','smtp_port'=>587,'smtp_encryption'=>'tls','smtp_username'=>'secy.advisory@gmail.com','from_email'=>'secy.advisory@gmail.com','from_name'=>'x','recipient_email'=>'secretary@advisoryforum.in']);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'not configured') || str_contains($out, '"ok":false'), 'CHANGE_ME password refused before send');

$out = runCase(<<<PHP
<?php
\$_SERVER['REQUEST_METHOD'] = 'GET';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq7','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->assertPost();
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'Method not allowed') || str_contains($out, '"ok":false'), 'GET rejected');

$dir = sys_get_temp_dir() . '/afq-rate-' . getmypid();
@mkdir($dir, 0700, true);
$out = runCase(<<<PHP
<?php
\$_SERVER['REQUEST_METHOD'] = 'POST';
\$_SERVER['REMOTE_ADDR'] = '203.0.113.50';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$cfg = ['storage_path'=>'$dir','min_submit_seconds'=>4,'rate_limit_max'=>2,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]];
\$s = new FormSecurity(\$cfg);
\$s->enforceRateLimit('qa');
\$s->enforceRateLimit('qa');
\$s->enforceRateLimit('qa');
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'Too many') || str_contains($out, '"ok":false'), 'rate limit enforced');

echo "\nSummary: $pass passed, $fail failed\n";
exit($fail > 0 ? 1 : 0);
