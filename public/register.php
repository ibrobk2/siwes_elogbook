<?php
// Registration page for SIWES E-Logbook System
require_once '../config/config.php';

session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle registration form submission
$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $matric_no = trim($_POST['matric_no']);
    $password = trim($_POST['password']);
    $course = trim($_POST['course']);
    $level = trim($_POST['level']);
    $role = 'student'; // Always student for public registration

    if (empty($fullname) || empty($email) || empty($phone) || empty($matric_no) || empty($password) || empty($course) || empty($level)) {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = "Email already exists. Please use a different email.";
            } else {
                // Insert new user
                $hashedPassword = md5($password);
                $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$fullname, $email, $phone, $hashedPassword, $role]);
                $userId = $pdo->lastInsertId();

                // Create student record
                $stmt = $pdo->prepare("INSERT INTO students (user_id, matric_no, course_of_study, level) VALUES (?, ?, ?, ?)");
                $stmt->execute([$userId, $matric_no, $course, $level]);

                $success = "Registration successful! You can now login.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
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
                    <h2 class="text-white mb-0">Register for SIWES E-Logbook</h2>
                    <p class="text-white-50 mt-1">Create your account to get started.</p>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                    <?php endif; ?>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form action="register.php" method="post">
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="matric_no" class="form-label">Matric Number</label>
                            <input type="text" class="form-control" id="matric_no" name="matric_no" placeholder="e.g. U12CS1001" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" placeholder="e.g. 08012345678" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <div class="form-group">
                            <label for="course" class="form-label">Course of Study</label>
                            <input type="text" class="form-control" id="course" name="course" placeholder="e.g. Computer Science" required>
                        </div>
                        <div class="form-group">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-control" id="level" name="level" required>
                                <option value="100">100 Level</option>
                                <option value="200">200 Level</option>
                                <option value="300">300 Level</option>
                                <option value="400">400 Level</option>
                                <option value="500">500 Level</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-green btn-block btn-lg">Register as Student</button>
                    </form>
                    <div class="text-center mt-3">
                        <small class="text-muted">Already Have Account? <a href="login.php">Login Here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
?>
