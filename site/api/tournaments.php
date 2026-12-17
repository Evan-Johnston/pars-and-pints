<?php
header('Content-Type: application/json; charset=utf-8');

$month = $_GET['month'] ?? date('Y-m');
if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid month format. Use YYYY-MM.']);
    exit;
}

require_once __DIR__ . '/../admin/includes/db.php';

try {
    $start = $month . '-01';
    $end   = date('Y-m-t', strtotime($start));

    // Tournaments in the month
    $stmt = db()->prepare(
        'SELECT t.id, t.title, t.description, t.trackman_url,
                t.event_date, t.start_time, t.end_time, t.max_players,
                COUNT(r.id) as rsvp_count
         FROM tournaments t
         LEFT JOIN rsvps r ON r.tournament_id = t.id
         WHERE t.event_date BETWEEN ? AND ?
         GROUP BY t.id
         ORDER BY t.event_date ASC, t.start_time ASC'
    );
    $stmt->execute([$start, $end]);
    $tournaments = $stmt->fetchAll();

    // Hours of operation (all 7 days)
    $hours_raw = db()->query('SELECT day_of_week, open_time, close_time, is_closed FROM hours ORDER BY day_of_week')->fetchAll();
    $hours = [];
    foreach ($hours_raw as $h) {
        $hours[$h['day_of_week']] = [
            'open'   => $h['open_time']  ? substr($h['open_time'], 0, 5)  : null,
            'close'  => $h['close_time'] ? substr($h['close_time'], 0, 5) : null,
            'closed' => (bool)$h['is_closed'],
        ];
    }

    // Drink specials active this month (recurring by day + one-off dates in range)
    $specials_stmt = db()->prepare(
        'SELECT id, type, name, description, price, day_of_week, special_date
         FROM drink_specials
         WHERE active = 1
           AND (day_of_week IS NOT NULL
                OR (special_date BETWEEN ? AND ?))'
    );
    $specials_stmt->execute([$start, $end]);
    $specials = $specials_stmt->fetchAll();

    // Active announcements
    $announcements = db()->query(
        'SELECT id, title, body, created_at FROM announcements WHERE active = 1 ORDER BY created_at DESC'
    )->fetchAll();

    echo json_encode([
        'month'         => $month,
        'tournaments'   => $tournaments,
        'hours'         => $hours,
        'specials'      => $specials,
        'announcements' => $announcements,
    ], JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database not connected.', 'tournaments' => [], 'hours' => [], 'specials' => [], 'announcements' => []]);
}
