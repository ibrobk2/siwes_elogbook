<?php
// Forgot Password - Step 2: Reset Password
require_once '../config/config.php';

session_start();

// Ensure the user has verified their email first
if (!isset($_SESSION['reset_email'])) {
    header('Location: forgot_password.php');
    exit;
}

$email = $_SESSION['reset_email'];

include '../includes/header.php';
?>

<div class="login-container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-sm-11 col-12">
            <div class="card login-card shadow-lg border-0">
                <div class="card-header text-center bg-green">
                    <h2 class="text-white mb-0">Create New Password</h2>
                    <p class="text-white-50 mt-1">For account: <strong><?php echo htmlspecialchars($email); ?></strong></p>
                </div>
                <div class="card-body p-4">
                    <form id="resetPasswordForm">
                        <div class="form-group mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="password" placeholder="Enter at least 6 characters" required>
                        </div>
                        <div class="form-group mb-4">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Repeat your new password" required>
                        </div>
                        <button type="submit" class="btn btn-green btn-block btn-lg" id="resetBtn">
                            <i class="fas fa-key mr-2"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('resetPasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const password = document.getElementById('new_password').value;
    const confirm = document.getElementById('confirm_password').value;
    const btn = document.getElementById('resetBtn');
    
    if (password.length < 6) {
        Swal.fire('Wait!', 'Password must be at least 6 characters.', 'warning');
        return;
    }
    
    if (password !== confirm) {
        Swal.fire('Mismatch!', 'Passwords do not match.', 'error');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';

    fetch('<?php echo BASE_URL; ?>api/reset_password_process.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ password: password })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Your password has been changed successfully. You can now login.',
                confirmButtonColor: '#28a745'
            }).then(() => {
                window.location.href = 'login.php';
            });
        } else {
            Swal.fire('Error', data.error, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-key mr-2"></i> Update Password';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-key mr-2"></i> Update Password';
    });
});
</script>

<?php
include '../includes/footer.php';
?>
