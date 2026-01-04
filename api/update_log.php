<?php
// API endpoint to update a log entry
require_once '../config/config.php';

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

$id = isset($_POST['id']) ? $_POST['id'] : null;
$date = isset($_POST['date']) ? $_POST['date'] : '';
$activity = isset($_POST['activity']) ? $_POST['activity'] : '';

if (!$id || empty($date) || empty($activity)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID, date, and activity are required']);
    exit;
}

try {
    // Ensure the log belongs to the student and is still pending
    $stmt = $pdo->prepare("SELECT l.* FROM logbook_entries l 
                           JOIN students s ON l.student_id = s.id 
                           WHERE l.id = ? AND s.user_id = ? AND l.status = 'pending'");
    $stmt->execute([$id, $_SESSION['user_id']]);
    $log = $stmt->fetch();

    if (!$log) {
        http_response_code(404);
        echo json_encode(['error' => 'Log entry not found or cannot be edited']);
        exit;
    }

    $attachment = $log['attachment']; // Keep old attachment by default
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
            // Optional: delete old file
        }
    }

    $stmt = $pdo->prepare("UPDATE logbook_entries SET activity_date = ?, activity_description = ?, attachment = ? WHERE id = ?");
    $stmt->execute([$date, $activity, $attachment, $id]);
    
    echo json_encode(['success' => true, 'message' => 'Log entry updated successfully']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
