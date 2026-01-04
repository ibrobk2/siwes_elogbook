<?php
// API to assign supervisors to a student (Admin only)
require_once '../../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$studentId = isset($input['student_id']) ? $input['student_id'] : null;
$indId = isset($input['industry_supervisor_id']) ? $input['industry_supervisor_id'] : null;
$instId = isset($input['institution_supervisor_id']) ? $input['institution_supervisor_id'] : null;
$sessionId = isset($input['session_id']) ? $input['session_id'] : null;

if (!$studentId || !$indId || !$instId || !$sessionId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'All fields are required']);
    exit;
}

try {
    // Check if assignment already exists
    $stmt = $pdo->prepare("SELECT id FROM assignments WHERE student_id = ? AND session_id = ?");
    $stmt->execute([$studentId, $sessionId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE assignments SET industry_supervisor_id = ?, institution_supervisor_id = ? WHERE id = ?");
        $stmt->execute([$indId, $instId, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO assignments (student_id, industry_supervisor_id, institution_supervisor_id, session_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$studentId, $indId, $instId, $sessionId]);
    }
    
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
