<?php
// Edit log page for students
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    header('Location: view_logs.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';

// Fetch log details
$stmt = $pdo->prepare("SELECT l.* FROM logbook_entries l JOIN students s ON l.student_id = s.id WHERE l.id = ? AND s.user_id = ? AND l.status = 'pending'");
$stmt->execute([$id, $_SESSION['user_id']]);
$log = $stmt->fetch();

if (!$log) {
    echo '<div class="alert alert-danger">Log entry not found or already approved/rejected.</div>';
    include '../../includes/footer.php';
    exit;
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-green text-white">
                <h4 class="mb-0"><i class="fas fa-edit mr-2"></i>Edit Log Entry</h4>
            </div>
            <div class="card-body">
                <form id="editLogForm" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $log['id']; ?>">
                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar-alt mr-1"></i> Date:</label>
                        <input type="date" class="form-control" id="date" name="date" required value="<?php echo $log['activity_date']; ?>">
                    </div>
                    <div class="form-group">
                        <label for="activity"><i class="fas fa-edit mr-1"></i> Activity Description:</label>
                        <textarea class="form-control" id="activity" name="activity" rows="5" required><?php echo htmlspecialchars($log['activity_description']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="evidence"><i class="fas fa-paperclip mr-1"></i> Update Evidence (Optional):</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="evidence" name="evidence" accept=".pdf,.jpg,.jpeg,.png">
                            <label class="custom-file-label" for="evidence"><?php echo $log['attachment'] ? $log['attachment'] : 'Choose file...'; ?></label>
                        </div>
                        <small class="text-muted">Leave empty to keep current attachment.</small>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="view_logs.php" class="btn btn-outline-secondary py-2 px-4">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </a>
                        <button type="submit" class="btn btn-green py-2 px-5">
                            <i class="fas fa-save mr-2"></i> Update Log
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('editLogForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';

    fetch('<?php echo BASE_URL; ?>api/update_log.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: data.message,
                confirmButtonColor: '#28a745'
            }).then(() => {
                window.location.href = 'view_logs.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: data.error || 'Something went wrong!',
                confirmButtonColor: '#28a745'
            });
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Update Log';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Fetch Error',
            text: 'An error occurred: ' + error.message,
            confirmButtonColor: '#28a745'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Update Log';
    });
});

document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    var fileName = e.target.files[0].name;
    var nextSibling = e.target.nextElementSibling;
    nextSibling.innerText = fileName;
});
</script>

<?php
include '../../includes/footer.php';
?>
