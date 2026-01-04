<?php
// Institution supervisor dashboard for SIWES E-Logbook System
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'institution_supervisor') {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="jumbotron shadow-sm bg-white py-4 border rounded-lg">
            <h2 class="display-5 text-green"><i class="fas fa-university mr-3"></i>Institutional Supervisor Dashboard</h2>
            <p class="lead text-muted">Verify student logs and provide institutional feedback for SIWES participants.</p>
            <hr class="my-3">
            <p>Welcome back, <strong><?php echo $_SESSION['name']; ?></strong>! Monitor your assigned students below.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-file-signature fa-3x mb-3 text-success"></i>
                <h5 class="card-title">Verify Logs</h5>
                <p class="card-text text-muted small">Verify and sign off student logbook entries.</p>
                <a href="<?php echo BASE_URL; ?>public/logbook/approve_log.php" class="btn btn-green btn-sm btn-block">Verify Logs</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-user-graduate fa-3x mb-3 text-info"></i>
                <h5 class="card-title">View Students</h5>
                <p class="card-text text-muted small">List of students under your supervision.</p>
                <a href="<?php echo BASE_URL; ?>public/supervisor/view_students.php" class="btn btn-info btn-sm btn-block">View Students</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-clipboard-check fa-3x mb-3 text-warning"></i>
                <h5 class="card-title">Final Remarks</h5>
                <p class="card-text text-muted small">Provide institutional remarks and grades.</p>
                <a href="<?php echo BASE_URL; ?>public/supervisor/submit_remarks.php" class="btn btn-warning btn-sm btn-block text-white">Remarks</a>
            </div>
        </div>
    </div>
</div>

<?php
include '../../includes/footer.php';
?>
