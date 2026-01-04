<?php
// API to create a new user (Admin only)
require_once '../../config/config.php';

header('Content-Type: application/json');

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$fullname = isset($input['fullname']) ? trim($input['fullname']) : '';
$email = isset($input['email']) ? trim($input['email']) : '';
$phone = isset($input['phone']) ? trim($input['phone']) : '';
$matric_no = isset($input['matric_no']) ? trim($input['matric_no']) : '';
$password = isset($input['password']) ? trim($input['password']) : '';
$role = isset($input['role']) ? trim($input['role']) : '';

if (empty($fullname) || empty($email) || empty($phone) || empty($password) || empty($role)) {
    echo json_encode(['success' => false, 'error' => 'All fields are required.']);
    exit;
}

if ($role === 'student' && empty($matric_no)) {
    echo json_encode(['success' => false, 'error' => 'Matric number is required for students.']);
    exit;
}

if (!in_array($role, ['admin', 'industry_supervisor', 'institution_supervisor', 'student'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid role selected.']);
    exit;
}

try {
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Email already exists.']);
        exit;
    }

    // Start transaction
    $pdo->beginTransaction();

    // Insert user
    $hashedPassword = md5($password);
    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $email, $phone, $hashedPassword, $role]);
    $userId = $pdo->lastInsertId();

    // Create profile based on role
    if ($role === 'student') {
        $course = isset($input['course']) ? trim($input['course']) : 'N/A';
        $level = isset($input['level']) ? trim($input['level']) : '100';
        $stmt = $pdo->prepare("INSERT INTO students (user_id, matric_no, course_of_study, level) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $matric_no, $course, $level]);
    } elseif ($role === 'industry_supervisor' || $role === 'institution_supervisor') {
        $type = ($role === 'industry_supervisor') ? 'industry' : 'institution';
        $stmt = $pdo->prepare("INSERT INTO supervisors (user_id, type) VALUES (?, ?)");
        $stmt->execute([$userId, $type]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'User created successfully.']);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
