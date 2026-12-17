<?php
declare(strict_types=1);
require_once __DIR__ . '/../admin/includes/config.php';

/**
 * api/subscribe.php
 * Creates or upserts a Square Customer with email marketing opt-in.
 * Accepts POST JSON: { "email": "...", "given_name": "...", "family_name": "..." }
 */

define('SQ_TOKEN', SQ_CATALOG_TOKEN); // token lives in admin/includes/config.php (not in git)

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);

$email = trim((string)($body['email'] ?? ''));
if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid email required']);
    exit;
}

$given_name  = trim((string)($body['given_name']  ?? ''));
$family_name = trim((string)($body['family_name'] ?? ''));
$phone       = trim((string)($body['phone']       ?? ''));

// Search for existing customer by email first
$search_payload = json_encode([
    'query' => [
        'filter' => [
            'email_address' => [
                'exact' => $email,
            ],
        ],
    ],
    'limit' => 1,
]);

$ch = curl_init('https://connect.squareup.com/v2/customers/search');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $search_payload,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . SQ_TOKEN,
        'Square-Version: 2024-04-17',
        'Content-Type: application/json',
    ],
]);
$search_body   = curl_exec($ch);
$search_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$search_data = json_decode($search_body, true);
$existing    = $search_data['customers'][0] ?? null;

if ($existing) {
    // Customer already exists — update their marketing opt-in if not already set
    $customer_id = $existing['id'];
    $update_payload = json_encode([
        'email_address'            => $email,
        'given_name'               => $given_name ?: ($existing['given_name'] ?? ''),
        'family_name'              => $family_name ?: ($existing['family_name'] ?? ''),
        'email_unsubscribed_status' => 'NOT_UNSUBSCRIBED',
    ]);

    $ch = curl_init('https://connect.squareup.com/v2/customers/' . $customer_id);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_CUSTOMREQUEST  => 'PUT',
        CURLOPT_POSTFIELDS     => $update_payload,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . SQ_TOKEN,
            'Square-Version: 2024-04-17',
            'Content-Type: application/json',
        ],
    ]);
    $resp_body   = curl_exec($ch);
    $resp_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($resp_status === 200) {
        echo json_encode(['success' => true, 'status' => 'updated']);
    } else {
        $err = json_decode($resp_body, true);
        http_response_code(502);
        echo json_encode(['error' => 'Could not update subscriber', 'detail' => $err]);
    }
    exit;
}

// New customer — create with marketing opt-in
$create_payload = json_encode(array_filter([
    'idempotency_key'           => bin2hex(random_bytes(16)),
    'email_address'             => $email,
    'given_name'                => $given_name,
    'family_name'               => $family_name,
    'phone_number'              => $phone ?: null,
    'email_unsubscribed_status' => 'NOT_UNSUBSCRIBED',
    'note'                      => 'Newsletter signup via website',
    'source_name'               => 'parsandpints.com',
]));

$ch = curl_init('https://connect.squareup.com/v2/customers');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $create_payload,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . SQ_TOKEN,
        'Square-Version: 2024-04-17',
        'Content-Type: application/json',
    ],
]);
$resp_body   = curl_exec($ch);
$resp_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($resp_status === 200 || $resp_status === 201) {
    echo json_encode(['success' => true, 'status' => 'created']);
} else {
    $err = json_decode($resp_body, true);
    http_response_code(502);
    echo json_encode(['error' => 'Could not create subscriber', 'detail' => $err]);
}
