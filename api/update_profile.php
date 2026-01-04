<?php
// API to update user profile
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$input = json_decode(file_get_contents('php://input'), true);

$fullname = isset($input['fullname']) ? trim($input['fullname']) : '';
$phone = isset($input['phone']) ? trim($input['phone']) : '';

if (empty($fullname) || empty($phone)) {
    echo json_encode(['success' => false, 'error' => 'Full Name and Phone Number are required.']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Update basic user info
    $stmt = $pdo->prepare("UPDATE users SET fullname = ?, phone = ? WHERE id = ?");
    $stmt->execute([$fullname, $phone, $user_id]);
    
    // Update session name
    $_SESSION['name'] = $fullname;

    // 2. Update role-specific info if student
    if ($role === 'student') {
        $matric_no = isset($input['matric_no']) ? trim($input['matric_no']) : '';
        $course = isset($input['course']) ? trim($input['course']) : '';
        $level = isset($input['level']) ? trim($input['level']) : '';

        if (empty($matric_no) || empty($course) || empty($level)) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'error' => 'All student fields are required.']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE students SET matric_no = ?, course_of_study = ?, level = ? WHERE user_id = ?");
        $stmt->execute([$matric_no, $course, $level, $user_id]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
} catch (PDOException $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
