<?php
// API to verify if email exists for password recovery
require_once '../config/config.php';

header('Content-Type: application/json');

session_start();

$input = json_decode(file_get_contents('php://input'), true);
$email = isset($input['email']) ? trim($input['email']) : '';

if (empty($email)) {
    echo json_encode(['success' => false, 'error' => 'Email address is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Store email in session to allow access to reset page
        $_SESSION['reset_email'] = $email;
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'No account found with this email address.']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Internal server error.']);
}
