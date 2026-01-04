<?php
// Export Data to CSV (Excel compatible)
require_once '../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'institution_supervisor'])) {
    die("Unauthorized access");
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=siwes_logs_'.date('Y-m-d').'.csv');

$output = fopen('php://output', 'w');

// Set CSV header
fputcsv($output, array('Student Name', 'Matric No', 'Phone', 'Course', 'Level', 'Date', 'Activity Title', 'Description', 'Status'));

try {
    $stmt = $pdo->query("SELECT u.fullname, s.matric_no, u.phone, s.course_of_study, s.level, l.activity_date, l.activity_title, l.activity_description, l.status 
                         FROM logbook_entries l 
                         JOIN students s ON l.student_id = s.id 
                         JOIN users u ON s.user_id = u.id 
                         ORDER BY l.activity_date DESC");
                         
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }
} catch (PDOException $e) {
    // Cannot output error message after headers set for download, but we should log it
}

fclose($output);
exit;
?>
