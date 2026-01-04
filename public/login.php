<?php
// Login page for SIWES E-Logbook System
require_once '../config/config.php';

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, password, role, fullname FROM users WHERE email = ?");

                $stmt->execute([$email]);
                $user = $stmt->fetch();
                if ($user && md5($password) == $user['password']) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['name'] = $user['fullname'];
                    // Redirect based on role

                    switch ($user['role']) {
                        case 'student':
                            header('Location: dashboard/student.php');
                            break;
                        case 'industry_supervisor':
                            header('Location: dashboard/supervisor.php');
                            break;
                        case 'institution_supervisor':
                            header('Location: dashboard/institution.php');
                            break;
                        case 'admin':
                            header('Location: dashboard/admin.php');
                            break;
                        default:
                            $error = "Invalid role.";
                            break;
                    }
                    exit;
                } else {
                    $error = "Invalid email or password.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

include '../includes/header.php';
?>

<div class="login-container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-sm-10 col-12">
            <div class="card login-card">
                <div class="card-header text-center bg-green">
                    <h2 class="text-white mb-0">Login to SIWES E-Logbook</h2>
                    <p class="text-white-50 mt-1">Welcome back! Please sign in to your account.</p>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form action="login.php" method="post">
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            <div class="text-right mt-1">
                                <a href="forgot_password.php" class="small text-green">Forgot Password?</a>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-green btn-block btn-lg">Sign In</button>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">Don't have an account? <a href="register.php">Register here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
