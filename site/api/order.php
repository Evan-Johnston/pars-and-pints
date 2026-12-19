<?php
declare(strict_types=1);
require_once __DIR__ . '/../admin/includes/config.php';

/**
 * api/order.php
 * Creates a Square Order + Payment from the client cart submission.
 *
 * POST JSON body:
 *   {
 *     action?: string,              // complete_split for the second payment of a split order
 *     source_id:  string,           // payment nonce from Square Web Payments SDK
 *     payment_method?: string,      // card | gift-card
 *     line_items: [{
 *       variation_id: string,
 *       quantity:     number,
 *       name:         string,
 *       price:        number         // cents, for our validation
 *     }],
 *     customer: { name, email?, phone? }
 *     discount_code?: string       // Square CatalogDiscount name/code
 *   }
 */

define('ORD_TOKEN',       SQ_CATALOG_TOKEN); // token lives in admin/includes/config.php (not in git)
define('ORD_LOCATION_ID', 'LDXGPJP9X92MJ');

header('Content-Type: application/json; charset=utf-8');

// Allow CORS from same origin only in production; permissive for dev
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin) {
    header('Access-Control-Allow-Origin: ' . htmlspecialchars($origin, ENT_QUOTES));
}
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

$body = json_decode(file_get_contents('php://input'), true);
if (!$body || !is_array($body)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON body']);
    exit;
}

$action = trim((string)($body['action'] ?? 'create_order'));
$sourceId = trim((string)($body['source_id'] ?? ''));
$paymentMethod = trim((string)($body['payment_method'] ?? 'card'));
$lineItems = $body['line_items'] ?? [];
$customer = $body['customer'] ?? [];
$custName = trim((string)($customer['name'] ?? ''));
$discountCode = strtoupper(trim((string)($body['discount_code'] ?? '')));

// Basic validation
// A card/gift card token is required unless a discount makes the order free
// (that is confirmed with Square below, never taken from the browser).
if (!$sourceId && ($action === 'complete_split' || $discountCode === '')) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing source_id']);
    exit;
}
if ($action !== 'complete_split' && (!$lineItems || !is_array($lineItems))) {
    http_response_code(400);
    echo json_encode(['error' => 'Cart is empty']);
    exit;
}
if ($action !== 'complete_split' && !$custName) {
    http_response_code(400);
    echo json_encode(['error' => 'Customer name is required']);
    exit;
}

// Sanitize line items — only allow expected fields
$sqLineItems = [];
foreach ($lineItems as $li) {
    $varId = trim((string)($li['variation_id'] ?? ''));
    $qty   = max(1, (int)($li['quantity'] ?? 1));
    if (!$varId) continue;
    $mods = [];
    if (!empty($li['modifiers']) && is_array($li['modifiers'])) {
        foreach ($li['modifiers'] as $mod) {
            $modId = trim((string)($mod['id'] ?? ''));
            if ($modId) $mods[] = ['catalog_object_id' => $modId];
        }
    }
    $sqItem = [
        'quantity'          => (string)$qty,
        'catalog_object_id' => $varId,
        'item_type'         => 'ITEM',
    ];
    if ($mods) $sqItem['modifiers'] = $mods;
    $sqLineItems[] = $sqItem;
}
if ($action !== 'complete_split' && !$sqLineItems) {
    http_response_code(400);
    echo json_encode(['error' => 'No valid line items']);
    exit;
}

function sq_post(string $path, array $payload): array
{
    $ch = curl_init('https://connect.squareup.com/v2' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . ORD_TOKEN,
            'Square-Version: 2024-04-17',
            'Content-Type: application/json',
        ],
    ]);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => json_decode($body, true) ?? []];
}

function sq_get(string $path): array
{
    $ch = curl_init('https://connect.squareup.com/v2' . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 20,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . ORD_TOKEN,
            'Square-Version: 2024-04-17',
            'Content-Type: application/json',
        ],
    ]);
    $body   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['status' => $status, 'body' => json_decode($body, true) ?? []];
}

function sq_payment_error(array $res, string $fallback): string
{
    return $res['body']['errors'][0]['detail']
        ?? $res['body']['errors'][0]['code']
        ?? $fallback;
}

/**
 * Compare codes ignoring case, spaces and punctuation, so a customer typing
 * SAMPLECODE matches a Square discount named "Sample Code".
 */
function normalize_discount_code(string $code): string
{
    return preg_replace('/[^A-Z0-9]/', '', strtoupper($code)) ?? '';
}

function find_square_discount_id(string $code): ?string
{
    $code = normalize_discount_code($code);
    if ($code === '') return null;

    $cursor = '';
    do {
        $path = '/catalog/list?types=DISCOUNT';
        if ($cursor !== '') {
            $path .= '&cursor=' . rawurlencode($cursor);
        }

        $res = sq_get($path);
        if ($res['status'] !== 200) {
            throw new RuntimeException($res['body']['errors'][0]['detail'] ?? 'Could not verify discount code');
        }

        foreach (($res['body']['objects'] ?? []) as $obj) {
            if (($obj['type'] ?? '') !== 'DISCOUNT') continue;
            $name = normalize_discount_code((string)($obj['discount_data']['name'] ?? ''));
            if ($name !== '' && $name === $code) {
                return (string)$obj['id'];
            }
        }

        $cursor = (string)($res['body']['cursor'] ?? '');
    } while ($cursor !== '');

    return null;
}

function sq_uuid(): string
{
    return bin2hex(random_bytes(4)) . '-'
         . bin2hex(random_bytes(2)) . '-'
         . bin2hex(random_bytes(2)) . '-'
         . bin2hex(random_bytes(2)) . '-'
         . bin2hex(random_bytes(6));
}

function pay_square_order(string $orderId, array $paymentIds): array
{
    return sq_post('/orders/' . rawurlencode($orderId) . '/pay', [
        'idempotency_key' => sq_uuid(),
        'payment_ids' => array_values($paymentIds),
    ]);
}

if ($action === 'complete_split') {
    $orderId = trim((string)($body['order_id'] ?? ''));
    $paymentIds = $body['payment_ids'] ?? [];
    $amountDue = max(0, (int)($body['amount_due'] ?? 0));
    $email = trim((string)($body['customer']['email'] ?? ''));

    if (!$orderId || !$paymentIds || !is_array($paymentIds) || $amountDue <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing split payment details']);
        exit;
    }

    $payPayload = [
        'idempotency_key' => sq_uuid(),
        'source_id' => $sourceId,
        'amount_money' => ['amount' => $amountDue, 'currency' => 'USD'],
        'order_id' => $orderId,
        'location_id' => ORD_LOCATION_ID,
        'autocomplete' => false,
        'note' => 'Online order balance payment',
    ];
    if ($email) $payPayload['buyer_email_address'] = $email;

    $payRes = sq_post('/payments', $payPayload);
    if ($payRes['status'] !== 200) {
        http_response_code(502);
        echo json_encode(['error' => sq_payment_error($payRes, 'Balance payment failed'), 'order_id' => $orderId]);
        exit;
    }

    $payment = $payRes['body']['payment'];
    $allPaymentIds = array_merge($paymentIds, [$payment['id']]);
    $payOrderRes = pay_square_order($orderId, $allPaymentIds);
    if ($payOrderRes['status'] !== 200) {
        http_response_code(502);
        echo json_encode(['error' => sq_payment_error($payOrderRes, 'Could not complete order'), 'order_id' => $orderId]);
        exit;
    }

    echo json_encode([
        'success' => true,
        'order_id' => $orderId,
        'payment_id' => $payment['id'],
        'payment_ids' => $allPaymentIds,
        'receipt_url' => $payment['receipt_url'] ?? null,
        'total' => $payOrderRes['body']['order']['total_money']['amount'] ?? null,
    ]);
    exit;
}

// Build fulfillment recipient (only include fields with values)
$recipient = ['display_name' => $custName];
$phone = trim((string)($customer['phone'] ?? ''));
$email = trim((string)($customer['email'] ?? ''));
if ($phone) $recipient['phone_number']  = $phone;
if ($email) $recipient['email_address'] = $email;

// Step 1: Create the Order
$orderPayload = [
    'idempotency_key' => sq_uuid(),
    'order' => [
        'location_id' => ORD_LOCATION_ID,
        'line_items'  => $sqLineItems,
        'pricing_options' => [
            'auto_apply_discounts' => true,
            'auto_apply_taxes' => true,
        ],
        'fulfillments' => [[
            'type'  => 'PICKUP',
            'state' => 'PROPOSED',
            'pickup_details' => [
                'schedule_type' => 'ASAP',
                'recipient'     => $recipient,
            ],
        ]],
    ],
];

if ($discountCode !== '') {
    try {
        $discountId = find_square_discount_id($discountCode);
    } catch (Throwable $e) {
        http_response_code(502);
        echo json_encode(['error' => $e->getMessage()]);
        exit;
    }

    if (!$discountId) {
        http_response_code(400);
        echo json_encode(['error' => 'Discount code not found']);
        exit;
    }

    $orderPayload['order']['discounts'] = [[
        'uid' => 'discount-' . substr(hash('sha256', $discountCode), 0, 16),
        'catalog_object_id' => $discountId,
        'scope' => 'ORDER',
    ]];
}

// No payment token: only continue if Square itself says the total is $0.
if (!$sourceId) {
    $calcOrder = $orderPayload['order'];
    unset($calcOrder['fulfillments']);
    $calcRes = sq_post('/orders/calculate', ['order' => $calcOrder]);
    $calcTotal = $calcRes['body']['order']['total_money']['amount'] ?? null;
    if ($calcRes['status'] !== 200 || $calcTotal !== 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Payment details are required for this order']);
        exit;
    }
}

$orderRes = sq_post('/orders', $orderPayload);

if ($orderRes['status'] !== 200) {
    http_response_code(502);
    $err = $orderRes['body']['errors'][0]['detail'] ?? 'Order creation failed';
    echo json_encode(['error' => $err]);
    exit;
}

$order      = $orderRes['body']['order'];
$orderId    = $order['id'];
$totalCents = $order['total_money']['amount'] ?? 0;

// Fully discounted order: Square rejects $0 payments, so close the order
// with no payments attached instead.
if ($totalCents === 0) {
    $payOrderRes = pay_square_order($orderId, []);
    if ($payOrderRes['status'] !== 200) {
        http_response_code(502);
        echo json_encode(['error' => sq_payment_error($payOrderRes, 'Could not complete order'), 'order_id' => $orderId]);
        exit;
    }
    echo json_encode([
        'success'     => true,
        'order_id'    => $orderId,
        'payment_id'  => null,
        'receipt_url' => null,
        'total'       => 0,
    ]);
    exit;
}
if (!$sourceId) {
    http_response_code(400);
    echo json_encode(['error' => 'Payment details are required for this order', 'order_id' => $orderId]);
    exit;
}

// Step 2: Process Payment (linked to the order)
$payPayload = [
    'idempotency_key' => sq_uuid(),
    'source_id'       => $sourceId,
    'amount_money'    => ['amount' => $totalCents, 'currency' => 'USD'],
    'order_id'        => $orderId,
    'location_id'     => ORD_LOCATION_ID,
    'note'            => 'Online order — ' . $custName,
];
if ($email) $payPayload['buyer_email_address'] = $email;
if ($paymentMethod === 'gift-card') {
    $payPayload['accept_partial_authorization'] = true;
    $payPayload['autocomplete'] = false;
}

$payRes = sq_post('/payments', $payPayload);

if ($payRes['status'] !== 200) {
    http_response_code(502);
    $err = sq_payment_error($payRes, 'Payment failed');
    echo json_encode(['error' => $err, 'order_id' => $orderId]);
    exit;
}

$payment = $payRes['body']['payment'];
$paidCents = (int)($payment['amount_money']['amount'] ?? 0);
$amountDue = max(0, $totalCents - $paidCents);

if ($paymentMethod === 'gift-card') {
    if ($amountDue > 0) {
        echo json_encode([
            'success' => false,
            'partial_payment' => true,
            'order_id' => $orderId,
            'payment_ids' => [$payment['id']],
            'amount_paid' => $paidCents,
            'amount_due' => $amountDue,
            'total' => $totalCents,
            'message' => 'Gift card applied. Please pay the remaining balance with a card.',
        ]);
        exit;
    }

    $payOrderRes = pay_square_order($orderId, [$payment['id']]);
    if ($payOrderRes['status'] !== 200) {
        http_response_code(502);
        echo json_encode(['error' => sq_payment_error($payOrderRes, 'Could not complete order'), 'order_id' => $orderId]);
        exit;
    }
}

echo json_encode([
    'success'     => true,
    'order_id'    => $orderId,
    'payment_id'  => $payment['id'],
    'receipt_url' => $payment['receipt_url'] ?? null,
    'total'       => $totalCents,
]);
