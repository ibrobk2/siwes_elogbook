<?php
// Admin dashboard for SIWES E-Logbook System
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="jumbotron shadow-sm bg-white py-4 border rounded-lg">
            <h2 class="display-5 text-green"><i class="fas fa-user-shield mr-3"></i>Admin Control Panel</h2>
            <p class="lead text-muted">Manage the SIWES E-Logbook system components and user associations.</p>
            <hr class="my-3">
            <p>Monitor student progress, assign supervisors, and generate system-wide reports.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-users fa-3x mb-3 text-green"></i>
                <h5 class="card-title">Manage Users</h5>
                <p class="card-text text-muted small">View, edit, or delete system users.</p>
                <a href="<?php echo BASE_URL; ?>public/admin/manage_users.php" class="btn btn-green btn-sm btn-block">Manage</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-link fa-3x mb-3 text-info"></i>
                <h5 class="card-title">Assign Supervisors</h5>
                <p class="card-text text-muted small">Link supervisors to students.</p>
                <a href="<?php echo BASE_URL; ?>public/admin/assign_supervisors.php" class="btn btn-info btn-sm btn-block">Assign Now</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-file-invoice fa-3x mb-3 text-warning"></i>
                <h5 class="card-title">View Reports</h5>
                <p class="card-text text-muted small">Review all logbook submissions.</p>
                <a href="<?php echo BASE_URL; ?>public/admin/view_reports.php" class="btn btn-warning btn-sm btn-block text-white">View Reports</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-body text-center py-4">
                <i class="fas fa-file-excel fa-3x mb-3 text-success"></i>
                <h5 class="card-title">Export Data</h5>
                <p class="card-text text-muted small">Download data in Excel format.</p>
                <a href="<?php echo BASE_URL; ?>reports/export_excel.php" class="btn btn-success btn-sm btn-block">Export Excel</a>
            </div>
        </div>
    </div>
</div>

<?php
include '../../includes/footer.php';
?>
