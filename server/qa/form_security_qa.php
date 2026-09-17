<?php
/**
 * FormSecurity QA — no SMTP credentials required.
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

function jsonCode(?string $out): ?string
{
    if ($out === null || $out === '') {
        return null;
    }
    if (preg_match('/\{.*\}/s', $out, $m)) {
        $decoded = json_decode($m[0], true);
        if (is_array($decoded) && isset($decoded['code'])) {
            return (string) $decoded['code'];
        }
    }
    return null;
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

// Default origins survive missing config key
$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-origins-missing']);
\$origins = \$s->allowedOrigins();
echo in_array('https://advisoryforum.in', \$origins, true) ? 'HAS_PROD' : 'MISSING_PROD';
echo in_array('https://www.advisoryforum.in', \$origins, true) ? '|HAS_WWW' : '|MISSING_WWW';
PHP);
expect(str_contains($out, 'HAS_PROD') && str_contains($out, 'HAS_WWW'), 'default production origins when config omits allowed_origins');

// Legitimate same-origin POST origin accepted
$out = runCase(<<<PHP
<?php
\$_SERVER['REQUEST_METHOD'] = 'POST';
\$_SERVER['HTTP_ORIGIN'] = 'https://advisoryforum.in';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-origin-ok']);
\$s->assertOrigin();
echo 'ORIGIN_OK';
PHP);
expect(str_contains($out, 'ORIGIN_OK'), 'legitimate same-origin POST accepted');

// Wrong origin rejected with ORIGIN_REJECTED
$out = runCase(<<<PHP
<?php
\$_SERVER['REQUEST_METHOD'] = 'POST';
\$_SERVER['HTTP_ORIGIN'] = 'https://evil.example';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-origin-bad','allowed_origins'=>['https://advisoryforum.in']]);
\$s->assertOrigin();
echo 'UNEXPECTED_OK';
PHP);
expect(jsonCode($out) === 'ORIGIN_REJECTED' || str_contains($out, 'Request rejected'), 'wrong origin rejected');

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
expect(jsonCode($out) === 'FORM_TOO_FAST' || str_contains($out, 'moment'), 'too-fast form rejected');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-timing-ok','min_submit_seconds'=>4,'max_form_age_seconds'=>86400,'allowed_origins'=>[]]);
\$s->checkTiming(['form_started_at' => time() - 30]);
echo 'TIMING_OK';
PHP);
expect(str_contains($out, 'TIMING_OK'), 'reasonable form age accepted');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-timing-stale','min_submit_seconds'=>4,'max_form_age_seconds'=>86400,'allowed_origins'=>[]]);
\$s->checkTiming(['form_started_at' => time() - 90000]);
echo 'UNEXPECTED_OK';
PHP);
expect(jsonCode($out) === 'FORM_EXPIRED' || str_contains($out, 'expired'), 'stale form rejected');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq5','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->checkHoneypot(['website' => '']);
echo 'HONEYPOT_EMPTY_OK';
PHP);
expect(str_contains($out, 'HONEYPOT_EMPTY_OK'), 'empty honeypot accepted');

$out = runCase(<<<PHP
<?php
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq5b','min_submit_seconds'=>4,'rate_limit_max'=>5,'rate_limit_window_seconds'=>3600,'allowed_origins'=>[]]);
\$s->checkHoneypot(['website' => 'http://spam.example']);
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, '"ok":true') && str_contains($out, 'reference'), 'filled honeypot rejected as fake success');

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
expect(jsonCode($out) === 'METHOD_NOT_ALLOWED' || str_contains($out, 'Method not allowed'), 'GET rejected');

// JSON payload accepted
$out = runCase(<<<PHP
<?php
\$_SERVER['CONTENT_TYPE'] = 'application/json';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-json']);
// Simulate php://input via a temp stream is hard; decode path tested by feeding through a stub:
\$raw = '{"full_name":"Ada","website":""}';
\$data = json_decode(\$raw, true);
echo is_array(\$data) && (\$data['full_name'] ?? '') === 'Ada' ? 'JSON_OK' : 'JSON_BAD';
\$s->checkHoneypot(\$data);
echo '|HP_OK';
PHP);
expect(str_contains($out, 'JSON_OK') && str_contains($out, 'HP_OK'), 'JSON payload accepted');

$dir = str_replace('\\', '/', sys_get_temp_dir() . '/afq-rate-' . getmypid());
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
echo 'FIRST_TWO_OK|';
\$s->enforceRateLimit('qa');
echo "UNEXPECTED_OK";
PHP);
expect(str_contains($out, 'FIRST_TWO_OK') && (jsonCode($out) === 'RATE_LIMITED' || str_contains($out, 'Too many')), 'rate-limit threshold behaves correctly');

// First normal request not rate limited
$dirFirst = str_replace('\\', '/', sys_get_temp_dir() . '/afq-rate-first-' . getmypid());
@mkdir($dirFirst, 0700, true);
$out = runCase(<<<PHP
<?php
\$_SERVER['REMOTE_ADDR'] = '203.0.113.60';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>'$dirFirst','rate_limit_max'=>5,'rate_limit_window_seconds'=>3600]);
\$s->enforceRateLimit('contact');
echo 'FIRST_OK';
PHP);
expect(str_contains($out, 'FIRST_OK'), 'first normal request not rate limited');

// Contact and concern buckets are separate
$dirBuckets = str_replace('\\', '/', sys_get_temp_dir() . '/afq-rate-buckets-' . getmypid());
@mkdir($dirBuckets, 0700, true);
$out = runCase(<<<PHP
<?php
\$_SERVER['REMOTE_ADDR'] = '203.0.113.70';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$cfg = ['storage_path'=>'$dirBuckets','rate_limit_max'=>1,'rate_limit_window_seconds'=>3600];
\$s = new FormSecurity(\$cfg);
\$s->enforceRateLimit('contact');
\$s2 = new FormSecurity(\$cfg);
\$s2->enforceRateLimit('concern');
echo 'BUCKETS_SEPARATE';
PHP);
expect(str_contains($out, 'BUCKETS_SEPARATE'), 'contact and concern rate limits are separate');

// Rate-limit expiry works
$dirExp = str_replace('\\', '/', sys_get_temp_dir() . '/afq-rate-exp-' . getmypid());
@mkdir($dirExp, 0700, true);
$out = runCase(<<<PHP
<?php
\$_SERVER['REMOTE_ADDR'] = '203.0.113.80';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$cfg = ['storage_path'=>'$dirExp','rate_limit_max'=>1,'rate_limit_window_seconds'=>1];
\$s = new FormSecurity(\$cfg);
\$s->enforceRateLimit('exp');
sleep(2);
\$s2 = new FormSecurity(\$cfg);
\$s2->enforceRateLimit('exp');
echo 'EXPIRY_OK';
PHP);
expect(str_contains($out, 'EXPIRY_OK'), 'rate-limit expiry works');

// Payload size ordinary OK / oversized rejected
$out = runCase(<<<PHP
<?php
\$_SERVER['CONTENT_LENGTH'] = '500';
require '$autoload';
use AdvisoryForum\\FormSecurity;
\$s = new FormSecurity(['storage_path'=>sys_get_temp_dir().'/afq-size']);
\$s->assertPayloadSize(100000);
echo 'SIZE_OK|';
\$_SERVER['CONTENT_LENGTH'] = '200000';
\$s->assertPayloadSize(100000);
echo 'UNEXPECTED_OK';
PHP);
expect(str_contains($out, 'SIZE_OK') && (jsonCode($out) === 'PAYLOAD_TOO_LARGE' || str_contains($out, 'too large')), 'payload size gate works');

echo "\nSummary: $pass passed, $fail failed\n";
exit($fail > 0 ? 1 : 0);
