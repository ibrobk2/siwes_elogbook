<?php
// API endpoint to add a log
require_once '../config/config.php';

// Uncomment for debugging
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Logic for adding log
$student_id = null;
$stmt = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

if (!$student) {
    // Auto-create student record if missing (for existing users who registered before the fix)
    try {
        $matric_no = "TEMP-" . strtoupper(substr(uniqid(), -6));
        $stmt = $pdo->prepare("INSERT INTO students (user_id, matric_no) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $matric_no]);
        $student_id = $pdo->lastInsertId();
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not create student record automatically: ' . $e->getMessage()]);
        exit;
    }
} else {
    $student_id = $student['id'];
}
$date = isset($_POST['date']) ? $_POST['date'] : '';
$activity = isset($_POST['activity']) ? $_POST['activity'] : '';
$week_no = 1; // Placeholder, could be calculated or passed

if (empty($date) || empty($activity)) {
    http_response_code(400);
    echo json_encode(['error' => 'Date and activity are required']);
    exit;
}

$attachment = null;
if (isset($_FILES['evidence']) && $_FILES['evidence']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../' . UPLOAD_DIR;
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $file_ext = pathinfo($_FILES['evidence']['name'], PATHINFO_EXTENSION);
    $filename = uniqid('log_', true) . '.' . $file_ext;
    $target_file = $upload_dir . $filename;
    
    if (move_uploaded_file($_FILES['evidence']['tmp_name'], $target_file)) {
        $attachment = $filename;
    }
}

try {
    $stmt = $pdo->prepare("INSERT INTO logbook_entries (student_id, week_no, activity_date, activity_title, activity_description, attachment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$student_id, $week_no, $date, 'Daily Log', $activity, $attachment]);
    echo json_encode(['success' => true, 'message' => 'Log added successfully']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
