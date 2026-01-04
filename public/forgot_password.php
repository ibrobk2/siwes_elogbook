<?php
// Forgot Password - Step 1: Email Verification
require_once '../config/config.php';

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

include '../includes/header.php';
?>

<div class="login-container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-sm-11 col-12">
            <div class="card login-card shadow-lg border-0">
                <div class="card-header text-center bg-green">
                    <h2 class="text-white mb-0">Password Recovery</h2>
                    <p class="text-white-50 mt-1">Enter your registered email to continue.</p>
                </div>
                <div class="card-body p-4">
                    <form id="forgotPasswordForm">
                        <div class="form-group mb-4">
                            <label for="recovery_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="recovery_email" name="email" placeholder="example@domain.com" required>
                            <small class="text-muted">We will verify if this email exists in our system.</small>
                        </div>
                        <button type="submit" class="btn btn-green btn-block btn-lg" id="verifyBtn">
                            <i class="fas fa-search mr-2"></i> Verify Email
                        </button>
                    </form>
                    <div class="text-center mt-4">
                        <a href="login.php" class="text-muted small"><i class="fas fa-arrow-left mr-1"></i> Back to Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = document.getElementById('recovery_email').value;
    const btn = document.getElementById('verifyBtn');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Verifying...';

    fetch('<?php echo BASE_URL; ?>api/verify_email.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Email Verified',
                text: 'Redirecting to password reset page...',
                timer: 2000,
                showConfirmButton: false,
                confirmButtonColor: '#28a745'
            });
            setTimeout(() => {
                window.location.href = 'reset_password.php';
            }, 2000);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops!',
                text: data.error,
                confirmButtonColor: '#28a745'
            });
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-search mr-2"></i> Verify Email';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-search mr-2"></i> Verify Email';
    });
});
</script>

<?php
include '../includes/footer.php';
?>
