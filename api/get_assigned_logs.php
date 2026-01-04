<?php
// API to fetch logs of students assigned to the logged-in supervisor
require_once '../config/config.php';

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    // 1. Get supervisor ID
    $stmt = $pdo->prepare("SELECT id, type FROM supervisors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $supervisor = $stmt->fetch();

    if (!$supervisor) {
        echo json_encode(['success' => false, 'error' => 'Supervisor record not found']);
        exit;
    }

    $supervisorId = $supervisor['id'];
    $type = $supervisor['type']; // 'industry' or 'institution'

    // 2. Fetch logs for assigned students
    // If industry supervisor, check assignments.industry_supervisor_id
    // If institution supervisor, check assignments.institution_supervisor_id
    $assignmentColumn = ($type === 'industry') ? 'industry_supervisor_id' : 'institution_supervisor_id';

    $sql = "SELECT l.*, u.fullname as student_name, s.matric_no 
            FROM logbook_entries l 
            JOIN students s ON l.student_id = s.id 
            JOIN users u ON s.user_id = u.id 
            JOIN assignments a ON s.id = a.student_id 
            WHERE a.$assignmentColumn = ? 
            ORDER BY l.activity_date DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$supervisorId]);
    $logs = $stmt->fetchAll();

    echo json_encode(['success' => true, 'logs' => $logs]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
