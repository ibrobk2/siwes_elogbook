<?php
// Main entry point for the SIWES E-Logbook System
require_once '../config/config.php';

// Redirect to login if not authenticated
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include header
include '../includes/header.php';
?>

<div class="container">
    <h1>Welcome to <?php echo SITE_NAME; ?></h1>
    <p>This is the main dashboard. Redirecting based on user role...</p>
</div>

<?php
// Include footer
include '../includes/footer.php';
?>
