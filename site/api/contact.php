<?php
declare(strict_types=1);
require_once __DIR__ . '/../admin/includes/config.php';

/**
 * api/contact.php
 * Handles "Text Us" form submissions.
 * Creates/upserts a Square Customer with name + phone, adds a note with their message,
 * and sends an email notification to the business.
 */

define('SQ_TOKEN', SQ_CATALOG_TOKEN); // token lives in admin/includes/config.php (not in git)
const NOTIFY_EMAIL = 'admin@parsandpints.com';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error' => 'Method not allowed']); exit; }

$raw  = file_get_contents('php://input');
$body = json_decode($raw, true);

$phone   = trim((string)($body['phone']   ?? ''));
$name    = trim((string)($body['name']    ?? ''));
$message = trim((string)($body['message'] ?? ''));
$notifyEmail = (bool)($body['notify_email'] ?? true);

if (!$phone) {
    http_response_code(400);
    echo json_encode(['error' => 'Phone number required']);
    exit;
}

// ── Split name into given / family ────────────────────────────
$parts       = explode(' ', $name, 2);
$given_name  = $parts[0] ?? '';
$family_name = $parts[1] ?? '';

// ── Search for existing customer by phone ─────────────────────
$search_payload = json_encode([
    'query' => ['filter' => ['phone_number' => ['exact' => $phone]]],
    'limit' => 1,
]);

$ch = curl_init('https://connect.squareup.com/v2/customers/search');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $search_payload,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . SQ_TOKEN, 'Square-Version: 2024-04-17', 'Content-Type: application/json'],
]);
$search_data = json_decode(curl_exec($ch), true);
curl_close($ch);

$existing    = $search_data['customers'][0] ?? null;
$customer_id = null;

if ($existing) {
    $customer_id = $existing['id'];
} else {
    // Create new customer
    $create_payload = json_encode([
        'idempotency_key' => bin2hex(random_bytes(16)),
        'phone_number'    => $phone,
        'given_name'      => $given_name,
        'family_name'     => $family_name,
        'source_name'     => 'parsandpints.com – Text Us',
    ]);
    $ch = curl_init('https://connect.squareup.com/v2/customers');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $create_payload,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . SQ_TOKEN, 'Square-Version: 2024-04-17', 'Content-Type: application/json'],
    ]);
    $create_data = json_decode(curl_exec($ch), true);
    curl_close($ch);
    $customer_id = $create_data['customer']['id'] ?? null;
}

// ── Add note to customer record ───────────────────────────────
if ($customer_id && $message) {
    $note_payload = json_encode([
        'customer_id' => $customer_id,
        'note'        => '[Text Us form] ' . $message,
    ]);
    $ch = curl_init('https://connect.squareup.com/v2/customers/' . $customer_id . '/segments');
    // Use customer notes endpoint instead
    $ch = curl_init('https://connect.squareup.com/v2/customers/' . $customer_id);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CUSTOMREQUEST  => 'PUT',
        CURLOPT_POSTFIELDS     => json_encode(['note' => '[Web] ' . date('Y-m-d') . ': ' . $message]),
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . SQ_TOKEN, 'Square-Version: 2024-04-17', 'Content-Type: application/json'],
    ]);
    curl_exec($ch);
    curl_close($ch);
}

// ── Email notification to business ───────────────────────────
if ($notifyEmail) {
    $subject = 'New Text Us message from ' . ($name ?: $phone);
    $body_text = "New message from the website:\n\n"
        . "Name:    " . ($name ?: '(not provided)') . "\n"
        . "Phone:   " . $phone . "\n"
        . "Message: " . ($message ?: '(no message)') . "\n\n"
        . "Sent: " . date('Y-m-d H:i:s T');

    mail(NOTIFY_EMAIL, $subject, $body_text, 'From: noreply@parsandpints.com');
}

echo json_encode(['success' => true]);
