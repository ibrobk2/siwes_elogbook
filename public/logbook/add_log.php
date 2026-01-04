<?php
// Add log page for students
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-green text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle mr-2"></i>Add New Log Entry</h4>
            </div>
            <div class="card-body">
                <form id="addLogForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="date"><i class="fas fa-calendar-alt mr-1"></i> Date:</label>
                        <input type="date" class="form-control" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="form-group">
                        <label for="activity"><i class="fas fa-edit mr-1"></i> Activity Description:</label>
                        <textarea class="form-control" id="activity" name="activity" rows="5" required placeholder="What did you do today?"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="evidence"><i class="fas fa-paperclip mr-1"></i> Evidence (Optional):</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="evidence" name="evidence" accept=".pdf,.jpg,.jpeg,.png">
                            <label class="custom-file-label" for="evidence">Choose file...</label>
                        </div>
                        <small class="text-muted">Upload images or PDF documents showing your work.</small>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary btn-block py-2">
                        <i class="fas fa-paper-plane mr-2"></i> Submit Log Entry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('addLogForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...';

    fetch('<?php echo BASE_URL; ?>api/add_log.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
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
            submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Submit Log Entry';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Fetch Error',
            text: 'An error occurred: ' + error.message,
            confirmButtonColor: '#6f42c1'
        });
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Submit Log Entry';
    });
});

// Update label on file selection
document.querySelector('.custom-file-input').addEventListener('change', function(e) {
    var fileName = e.target.files[0].name;
    var nextSibling = e.target.nextElementSibling;
    nextSibling.innerText = fileName;
});
</script>

<?php
include '../../includes/footer.php';
?>
