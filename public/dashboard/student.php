<?php
// Student dashboard for SIWES E-Logbook System
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

// Fetch student details
$stmt = $pdo->prepare("SELECT s.matric_no, s.course_of_study, s.level, u.phone 
                       FROM students s 
                       JOIN users u ON s.user_id = u.id 
                       WHERE s.user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch();

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="row">
    <div class="col-md-12">
        <div class="jumbotron shadow-sm bg-white py-4 border rounded-lg">
            <h2 class="display-5 text-green"><i class="fas fa-user-graduate mr-3"></i>Student Dashboard</h2>
            <p class="lead">Welcome back, <strong><?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'Student'; ?></strong>!</p>
            <div class="d-flex flex-wrap mt-2">
                <span class="badge badge-outline-success border-success text-success mr-2 mb-2 p-2">
                    <i class="fas fa-id-card mr-1"></i> <?php echo $student['matric_no']; ?>
                </span>
                <span class="badge badge-outline-success border-success text-success mr-2 mb-2 p-2">
                    <i class="fas fa-book mr-1"></i> <?php echo $student['course_of_study']; ?>
                </span>
                <span class="badge badge-outline-success border-success text-success mr-2 mb-2 p-2">
                    <i class="fas fa-layer-group mr-1"></i> <?php echo $student['level']; ?> Level
                </span>
                <span class="badge badge-outline-success border-success text-success mb-2 p-2">
                    <i class="fas fa-phone mr-1"></i> <?php echo $student['phone']; ?>
                </span>
            </div>
            <hr class="my-3">
            <p class="text-muted">Your SIWES progress is being tracked. Stay consistent with your logbook entries.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-primary text-white mb-4">
            <div class="card-body text-center">
                <i class="fas fa-plus-circle fa-3x mb-3"></i>
                <h5 class="card-title">New Entry</h5>
                <p class="card-text">Add your daily logbook activity.</p>
                <a href="<?php echo BASE_URL; ?>public/logbook/add_log.php" class="btn btn-light btn-sm">Add Log</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-info text-white mb-4">
            <div class="card-body text-center">
                <i class="fas fa-list-alt fa-3x mb-3"></i>
                <h5 class="card-title">View Logs</h5>
                <p class="card-text">Review and track your submissions.</p>
                <a href="<?php echo BASE_URL; ?>public/logbook/view_logs.php" class="btn btn-light btn-sm">View Logs</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 bg-success text-white mb-4">
            <div class="card-body text-center">
                <i class="fas fa-file-pdf fa-3x mb-3"></i>
                <h5 class="card-title">Reports</h5>
                <p class="card-text">Generate your SIWES report.</p>
                <a href="<?php echo BASE_URL; ?>reports/generate_pdf.php" class="btn btn-light btn-sm">Generate</a>
            </div>
        </div>
    </div>
</div>

<?php
include '../../includes/footer.php';
?>
