<?php
// API to submit performance evaluation (Supervisor only)
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$studentId = isset($input['student_id']) ? $input['student_id'] : null;
$weekNo = isset($input['week_no']) ? $input['week_no'] : 1;
$score = isset($input['performance_score']) ? $input['performance_score'] : null;
$remarks = isset($input['remarks']) ? trim($input['remarks']) : '';

if (!$studentId || $score === null || empty($remarks)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'All fields are required']);
    exit;
}

try {
    // 1. Get supervisor ID
    $stmt = $pdo->prepare("SELECT id FROM supervisors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $supervisor = $stmt->fetch();
    
    if (!$supervisor) {
        echo json_encode(['success' => false, 'error' => 'Supervisor record not found']);
        exit;
    }

    // 2. Insert evaluation
    $stmt = $pdo->prepare("INSERT INTO evaluations (student_id, supervisor_id, week_no, performance_score, remarks) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$studentId, $supervisor['id'], $weekNo, $score, $remarks]);

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
