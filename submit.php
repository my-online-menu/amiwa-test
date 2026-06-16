<?php
/**
 * submit.php — contact form handler (separate from the page).
 *
 * Receives the POST from contact.html, validates it, stores it in
 * data/submissions.json (the same file dashboard.php reads) and optionally
 * emails a notification. Then redirects back to the contact page with a status.
 *
 * NOTE: GitHub Pages serves only static files and will NOT run this script.
 * On a static host the form is handled client-side by assets/js/main.js.
 * Deploy this on a PHP-capable host to enable real server-side submissions.
 */
declare(strict_types=1);

const NOTIFY_EMAIL = 'info@amiwaitalia.com';
const DATA_DIR  = __DIR__ . '/data';
const DATA_FILE = DATA_DIR . '/submissions.json';

/** Redirect back to the form with a status flag. */
function back(string $status): void {
    header('Location: contact.html?status=' . rawurlencode($status) . '#form');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    back('error');
}

// Honeypot — bots fill this hidden field.
if (!empty($_POST['website'])) {
    back('error');
}

$name    = trim((string)($_POST['name'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$subject = trim((string)($_POST['subject'] ?? '')) ?: 'Richiesta informazioni';
$message = trim((string)($_POST['message'] ?? ''));

// Validation
if ($name === '' || mb_strlen($name) < 2
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || mb_strlen($message) < 10) {
    back('invalid');
}

$entry = [
    'id'      => bin2hex(random_bytes(6)),
    'date'    => date('c'),
    'name'    => $name,
    'email'   => $email,
    'phone'   => $phone,
    'subject' => $subject,
    'message' => $message,
    'ip'      => $_SERVER['REMOTE_ADDR'] ?? '',
];

// Append to JSON store (with file lock)
if (!is_dir(DATA_DIR)) {
    @mkdir(DATA_DIR, 0775, true);
}
$fp = @fopen(DATA_FILE, 'c+');
if ($fp === false) {
    back('error');
}
$saved = false;
if (flock($fp, LOCK_EX)) {
    $data = json_decode(stream_get_contents($fp) ?: '[]', true);
    if (!is_array($data)) {
        $data = [];
    }
    $data[] = $entry;
    rewind($fp);
    ftruncate($fp, 0);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fp);
    flock($fp, LOCK_UN);
    $saved = true;
}
fclose($fp);

if (!$saved) {
    back('error');
}

// Optional email notification (silently ignored if mail() isn't configured)
@mail(
    NOTIFY_EMAIL,
    'Nuovo messaggio dal sito: ' . $subject,
    "Nome: {$name}\nEmail: {$email}\nTelefono: {$phone}\nOggetto: {$subject}\n\n{$message}",
    'From: noreply@amiwaitalia.com'
);

back('success');
