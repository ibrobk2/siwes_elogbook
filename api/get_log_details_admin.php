<?php
// API to get detailed log info including student details (Supervisor/Admin only)
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor', 'admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    echo json_encode(['success' => false, 'error' => 'Log ID is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT l.*, u.fullname as student_name, s.matric_no, s.course_of_study, s.level 
                           FROM logbook_entries l 
                           JOIN students s ON l.student_id = s.id 
                           JOIN users u ON s.user_id = u.id 
                           WHERE l.id = ?");
    $stmt->execute([$id]);
    $log = $stmt->fetch();

    if ($log) {
        echo json_encode(['success' => true, 'log' => $log]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Log not found']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
