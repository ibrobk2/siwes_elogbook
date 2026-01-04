<?php
// Supervisor dashboard for SIWES E-Logbook System
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'industry_supervisor') {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="jumbotron shadow-sm bg-white py-4 border rounded-lg">
            <h2 class="display-5 text-green"><i class="fas fa-industry mr-3"></i>Industry Supervisor Dashboard</h2>
            <p class="lead text-muted">Manage and approve the daily logbook activities of your assigned students.</p>
            <hr class="my-3">
            <p>Welcome back, <strong><?php echo $_SESSION['name']; ?></strong>! You can track student progress below.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                <h5 class="card-title">Approve Logs</h5>
                <p class="card-text text-muted small">Review and approve daily student entries.</p>
                <a href="<?php echo BASE_URL; ?>public/logbook/approve_log.php" class="btn btn-green btn-sm btn-block">Approve Logs</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-users-cog fa-3x mb-3 text-info"></i>
                <h5 class="card-title">Assigned Students</h5>
                <p class="card-text text-muted small">View list of students assigned to you.</p>
                <a href="<?php echo BASE_URL; ?>public/supervisor/view_students.php" class="btn btn-info btn-sm btn-block">View Students</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-file-pdf fa-3x mb-3 text-warning"></i>
                <h5 class="card-title">Evaluation Reports</h5>
                <p class="card-text text-muted small">Generate final evaluation for students.</p>
                <a href="<?php echo BASE_URL; ?>reports/generate_pdf.php" class="btn btn-warning btn-sm btn-block text-white">Generate</a>
            </div>
        </div>
    </div>
</div>

<?php
include '../../includes/footer.php';
?>
