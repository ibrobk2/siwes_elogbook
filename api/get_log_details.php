<?php
// API endpoint to get a single log entry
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

$id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Log ID is required']);
    exit;
}

try {
    // Ensure the log belongs to the student
    $stmt = $pdo->prepare("SELECT l.* FROM logbook_entries l 
                           JOIN students s ON l.student_id = s.id 
                           WHERE l.id = ? AND s.user_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $log = $stmt->fetch();

    if ($log) {
        echo json_encode(['success' => true, 'log' => $log]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Log entry not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
