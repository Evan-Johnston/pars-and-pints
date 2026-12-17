<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

echo json_encode([
    'loggedIn' => !empty($_SESSION['staff_id']),
]);
