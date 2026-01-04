<?php
// API to fetch assignment-related data (Admin only)
require_once '../../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    // Get active session
    $stmt = $pdo->query("SELECT id FROM sessions WHERE is_active = 1 LIMIT 1");
    $session = $stmt->fetch();
    $sessionId = $session ? $session['id'] : null;

    // Get all students and their current assignments
    $session_query_id = $sessionId ? $sessionId : 0;
    $stmt = $pdo->query("SELECT s.id, u.fullname, s.matric_no, s.course_of_study, s.level, a.industry_supervisor_id, a.institution_supervisor_id 
                         FROM students s 
                         JOIN users u ON s.user_id = u.id 
                         LEFT JOIN assignments a ON s.id = a.student_id AND a.session_id = $session_query_id
                         ORDER BY u.fullname ASC");
    $students = $stmt->fetchAll();

    // Get industry supervisors
    $stmt = $pdo->query("SELECT s.id, u.fullname FROM supervisors s 
                         JOIN users u ON s.user_id = u.id 
                         WHERE s.type = 'industry' ORDER BY u.fullname ASC");
    $indSups = $stmt->fetchAll();

    // Get institution supervisors
    $stmt = $pdo->query("SELECT s.id, u.fullname FROM supervisors s 
                         JOIN users u ON s.user_id = u.id 
                         WHERE s.type = 'institution' ORDER BY u.fullname ASC");
    $instSups = $stmt->fetchAll();

    echo json_encode([
        'success' => true, 
        'students' => $students,
        'industry_supervisors' => $indSups,
        'institution_supervisors' => $instSups,
        'session_id' => $sessionId
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
