<?php
declare(strict_types=1);

require __DIR__ . '/../admin/includes/config.php';
require __DIR__ . '/../admin/includes/db.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');

try {
    $rows = db()->query(
        'SELECT question, answer
         FROM faqs
         WHERE active = 1
         ORDER BY sort_order ASC, id ASC'
    )->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['faqs' => $rows], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'FAQs unavailable']);
}
