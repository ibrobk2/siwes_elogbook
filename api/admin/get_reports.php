<?php
// API to fetch summarized reports for admin
require_once '../../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT u.fullname, s.matric_no, s.course_of_study, s.level, s.status, COUNT(l.id) as total_entries, MAX(l.activity_date) as latest_date 
                         FROM students s 
                         JOIN users u ON s.user_id = u.id 
                         LEFT JOIN logbook_entries l ON s.id = l.student_id 
                         GROUP BY s.id 
                         ORDER BY total_entries DESC");
    $reports = $stmt->fetchAll();
    echo json_encode(['success' => true, 'reports' => $reports]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
