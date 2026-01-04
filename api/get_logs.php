<?php
// API endpoint to get logs
require_once '../config/config.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Logic for getting logs
$stmt = $pdo->prepare("SELECT s.id FROM students s WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    echo json_encode(['logs' => []]);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM logbook_entries WHERE student_id = ? ORDER BY activity_date DESC");
$stmt->execute([$student['id']]);
$logs = $stmt->fetchAll();

echo json_encode(['logs' => $logs]);
