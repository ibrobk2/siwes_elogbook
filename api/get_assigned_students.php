<?php
// API to fetch students assigned to the logged-in supervisor
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    // 1. Get supervisor record
    $stmt = $pdo->prepare("SELECT id, type FROM supervisors WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $supervisor = $stmt->fetch();

    if (!$supervisor) {
        echo json_encode(['success' => false, 'error' => 'Supervisor record not found']);
        exit;
    }

    $supervisorId = $supervisor['id'];
    $type = $supervisor['type'];

    // 2. Fetch assigned students
    $assignmentColumn = ($type === 'industry') ? 'industry_supervisor_id' : 'institution_supervisor_id';

    $sql = "SELECT s.id, u.fullname, u.phone, s.matric_no, s.course_of_study, s.level, s.status 
            FROM students s 
            JOIN users u ON s.user_id = u.id 
            JOIN assignments a ON s.id = a.student_id 
            WHERE a.$assignmentColumn = ? 
            ORDER BY u.fullname ASC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$supervisorId]);
    $students = $stmt->fetchAll();

    echo json_encode(['success' => true, 'students' => $students]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
