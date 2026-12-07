<?php
// Worldbrand Classic Signs: website form -> email to info@ (v2.2)
// Nothing is saved on the server except a short-lived, anonymised send counter (spam limit).
declare(strict_types=1);
date_default_timezone_set('Africa/Johannesburg');

const TO_EMAIL   = 'info@worldbrandclassicsigns.co.za';
const FROM_EMAIL = 'info@worldbrandclassicsigns.co.za';
const SITE_HOST  = 'worldbrandclassicsigns.co.za';
const MAX_SENDS  = 5;      // per visitor...
const WINDOW_SEC = 600;    // ...per 10 minutes
const MIN_SECONDS_ON_PAGE = 3;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function reply(int $code, bool $ok, string $msg): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'msg' => $msg]);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') reply(405, false, 'Method not allowed');

// Only accept posts from our own website
$origin = $_SERVER['HTTP_ORIGIN'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
$host = strtolower((string)parse_url($origin, PHP_URL_HOST));
$allowed = [SITE_HOST, 'www.' . SITE_HOST];
if (getenv('WCS_TEST') === '1') $allowed[] = 'localhost';
if (!in_array($host, $allowed, true)) reply(403, false, 'Not allowed');

// Spam traps: hidden field must be empty; real people take a few seconds
if (trim((string)($_POST['website'] ?? '')) !== '') reply(200, true, 'Thanks');
$elapsed = (int)($_POST['t'] ?? 0);   // milliseconds the visitor spent on the page (measured in their browser)
if ($elapsed < MIN_SECONDS_ON_PAGE * 1000 || $elapsed > 86400000) reply(400, false, 'Please try again');

// Rate limit per visitor (IP is hashed, never stored as-is)
$dir = sys_get_temp_dir() . '/wcs-form';
if (!is_dir($dir)) @mkdir($dir, 0700, true);
$key = $dir . '/' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|wcs');
$now = time();
if (random_int(1, 20) === 1) foreach ((array)glob($dir . '/*') as $old) if (is_file($old) && filemtime($old) < $now - WINDOW_SEC) @unlink($old);
$hits = [];
if (is_file($key)) $hits = array_filter(array_map('intval', explode(',', (string)file_get_contents($key))), fn($x) => $x > $now - WINDOW_SEC);
if (count($hits) >= MAX_SENDS) reply(429, false, 'Too many messages, please WhatsApp or call us');

// Collect allowed fields only, with length limits
$fields = [
    'form' => 60, 'name' => 100, 'company' => 120, 'phone' => 40, 'email' => 160,
    'service' => 120, 'lit' => 40, 'size' => 80, 'location' => 120, 'when' => 60,
    'details' => 3000, 'message' => 3000,
];
$labels = [
    'name' => 'Name', 'company' => 'Business', 'phone' => 'Phone', 'email' => 'Email',
    'service' => 'Service', 'lit' => 'Illuminated', 'size' => 'Size', 'location' => 'Location',
    'when' => 'Timeline', 'details' => 'Details', 'message' => 'Message',
];
$d = [];
foreach ($fields as $f => $max) {
    $v = trim((string)($_POST[$f] ?? ''));
    $v = preg_replace('/[^\P{C}\n\t]/u', '', $v) ?? '';   // strip control characters except newline/tab
    if ($f !== 'details' && $f !== 'message') $v = trim(preg_replace('/\s+/u', ' ', $v) ?? '');
    $d[$f] = mb_substr($v, 0, $max);
}
if ($d['name'] === '' || $d['phone'] === '') reply(400, false, 'Name and phone are required');
if (($_POST['consent'] ?? '') === '') reply(400, false, 'Please tick the consent box');
if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) reply(400, false, 'Please check the email address');

$isQuote = $d['form'] === 'quote';
$oneLine = fn(string $s) => trim(preg_replace('/[\r\n]+/', ' ', $s) ?? '');
$subject = ($isQuote ? 'Quote request' : 'Website message') . ' from ' . $oneLine($d['name'])
         . ($isQuote && $d['service'] !== '' ? ' (' . $oneLine($d['service']) . ')' : '');

$body = ($isQuote ? "New quote request from the website\n" : "New message from the website contact form\n")
      . str_repeat('-', 40) . "\n";
foreach ($labels as $f => $label) if ($d[$f] !== '') $body .= $label . ': ' . $d[$f] . "\n";
$body .= str_repeat('-', 40) . "\nSent " . date('j M Y, H:i') . " from worldbrandclassicsigns.co.za\n"
       . ($d['email'] !== '' ? "Press Reply to answer the customer by email.\n" : "No email given: reply by phone or WhatsApp.\n");

$headers = [
    'From: "WCS Website" <' . FROM_EMAIL . '>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'X-Mailer: WCS-Website',
];
if ($d['email'] !== '') $headers[] = 'Reply-To: ' . $oneLine($d['email']);

$sent = @mail(TO_EMAIL, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers), '-f' . FROM_EMAIL);
if (!$sent) reply(500, false, 'Email could not be sent');

$hits[] = $now;
@file_put_contents($key, implode(',', $hits), LOCK_EX);
reply(200, true, 'Sent');
