<?php
// API to approve or reject a log entry
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$logId = isset($input['log_id']) ? $input['log_id'] : null;
$status = isset($input['status']) ? $input['status'] : null; // 'approved' or 'rejected'
$comment = isset($input['comment']) ? $input['comment'] : '';

if (!$logId || !$status) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Log ID and status are required']);
    exit;
}

try {
    // 1. Get supervisor info
    $stmt = $pdo->prepare("SELECT id, type FROM supervisors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $supervisor = $stmt->fetch();
    
    if (!$supervisor) {
        echo json_encode(['success' => false, 'error' => 'Supervisor not found']);
        exit;
    }

    // 2. Verify assignment (security check)
    $assignmentColumn = ($supervisor['type'] === 'industry') ? 'industry_supervisor_id' : 'institution_supervisor_id';
    
    $stmt = $pdo->prepare("SELECT l.id FROM logbook_entries l 
                           JOIN assignments a ON l.student_id = a.student_id 
                           WHERE l.id = ? AND a.$assignmentColumn = ?");
    $stmt->execute([$logId, $supervisor['id']]);
    
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'You are not assigned to this student']);
        exit;
    }

    // 3. Update log
    $stmt = $pdo->prepare("UPDATE logbook_entries SET status = ?, supervisor_comment = ? WHERE id = ?");
    $stmt->execute([$status, $comment, $logId]);
    
    echo json_encode(['success' => true, 'message' => "Log entry has been " . $status]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
