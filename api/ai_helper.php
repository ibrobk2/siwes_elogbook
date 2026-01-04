<?php
// API endpoint for AI helper (optional)
require_once '../config/config.php';

header('Content-Type: application/json');

// Placeholder for AI summarization logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $summary = "AI Summary: " . substr($data['text'], 0, 100) . "...";
    echo json_encode(['summary' => $summary]);
} else {
    echo json_encode(['error' => 'Method not allowed']);
}
?>
