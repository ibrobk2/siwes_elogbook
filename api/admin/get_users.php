<?php
// API to fetch all users (Admin only)
require_once '../../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT u.id, u.fullname, u.email, u.phone, u.role, s.course_of_study, s.level 
                         FROM users u 
                         LEFT JOIN students s ON u.id = s.user_id 
                         ORDER BY u.id DESC");
    $users = $stmt->fetchAll();
    echo json_encode(['success' => true, 'users' => $users]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
