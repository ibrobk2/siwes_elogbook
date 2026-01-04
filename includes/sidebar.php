<div class="col-md-3">
    <div class="list-group shadow-sm">
        <?php if ($_SESSION['role'] === 'student'): ?>
            <a href="<?php echo BASE_URL; ?>public/dashboard/student.php" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt mr-2 text-primary"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>public/logbook/add_log.php" class="list-group-item list-group-item-action">
                <i class="fas fa-plus-circle mr-2 text-success"></i> Add Log
            </a>
            <a href="<?php echo BASE_URL; ?>public/logbook/view_logs.php" class="list-group-item list-group-item-action">
                <i class="fas fa-list mr-2 text-info"></i> View Logs
            </a>
        <?php elseif ($_SESSION['role'] === 'industry_supervisor'): ?>
            <a href="<?php echo BASE_URL; ?>public/dashboard/supervisor.php" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt mr-2 text-green"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>public/logbook/approve_log.php" class="list-group-item list-group-item-action">
                <i class="fas fa-check-double mr-2 text-success"></i> Approve Logs
            </a>
            <a href="<?php echo BASE_URL; ?>public/supervisor/view_students.php" class="list-group-item list-group-item-action">
                <i class="fas fa-user-graduate mr-2 text-info"></i> My Students
            </a>
            <a href="<?php echo BASE_URL; ?>public/supervisor/submit_remarks.php" class="list-group-item list-group-item-action">
                <i class="fas fa-clipboard-check mr-2 text-warning"></i> Evaluation
            </a>
        <?php elseif ($_SESSION['role'] === 'admin'): ?>
            <a href="<?php echo BASE_URL; ?>public/dashboard/admin.php" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt mr-2 text-primary"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>public/admin/manage_users.php" class="list-group-item list-group-item-action">
                <i class="fas fa-users mr-2 text-green"></i> Manage Users
            </a>
            <a href="<?php echo BASE_URL; ?>public/admin/add_user.php" class="list-group-item list-group-item-action">
                <i class="fas fa-user-plus mr-2 text-success"></i> Add User
            </a>
            <a href="<?php echo BASE_URL; ?>public/admin/assign_supervisors.php" class="list-group-item list-group-item-action">
                <i class="fas fa-link mr-2 text-info"></i> Assign Supervisors
            </a>
            <a href="<?php echo BASE_URL; ?>public/admin/view_reports.php" class="list-group-item list-group-item-action">
                <i class="fas fa-file-alt mr-2 text-warning"></i> View Reports
            </a>
        <?php elseif ($_SESSION['role'] === 'institution_supervisor'): ?>
            <a href="<?php echo BASE_URL; ?>public/dashboard/institution.php" class="list-group-item list-group-item-action">
                <i class="fas fa-tachometer-alt mr-2 text-green"></i> Dashboard
            </a>
            <a href="<?php echo BASE_URL; ?>public/logbook/approve_log.php" class="list-group-item list-group-item-action">
                <i class="fas fa-certificate mr-2 text-success"></i> Verify Logs
            </a>
            <a href="<?php echo BASE_URL; ?>public/supervisor/view_students.php" class="list-group-item list-group-item-action">
                <i class="fas fa-user-graduate mr-2 text-info"></i> My Students
            </a>
            <a href="<?php echo BASE_URL; ?>public/supervisor/submit_remarks.php" class="list-group-item list-group-item-action">
                <i class="fas fa-clipboard-check mr-2 text-warning"></i> Evaluation
            </a>
        <?php endif; ?>
        
        <a href="<?php echo BASE_URL; ?>public/profile.php" class="list-group-item list-group-item-action bg-light font-weight-bold">
            <i class="fas fa-user-circle mr-2 text-green"></i> My Profile
        </a>
    </div>
</div>
<div class="col-md-9">
