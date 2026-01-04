<?php
// API to process password reset (Step 2)
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();

// Security: Check if email verification was completed
if (!isset($_SESSION['reset_email'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized session. Please verify your email again.']);
    exit;
}

$email = $_SESSION['reset_email'];
$input = json_decode(file_get_contents('php://input'), true);
$password = isset($input['password']) ? $input['password'] : '';

if (strlen($password) < 6) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters.']);
    exit;
}

try {
    $hashedPassword = md5($password);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    if ($stmt->execute([$hashedPassword, $email])) {
        // Clear reset session for security
        unset($_SESSION['reset_email']);
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update password.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error.']);
}
