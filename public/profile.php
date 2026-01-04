<?php
// Profile management page for SIWES E-Logbook System
require_once '../config/config.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch user basic data
$stmt = $pdo->prepare("SELECT fullname, email, phone FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch role-specific data if student
$student_data = null;
if ($role === 'student') {
    $stmt = $pdo->prepare("SELECT matric_no, course_of_study, level FROM students WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $student_data = $stmt->fetch();
}

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-green text-white">
        <h4 class="mb-0"><i class="fas fa-user-circle mr-2"></i>My Profile</h4>
    </div>
    <div class="card-body p-4">
        <form id="profileForm">
            <div class="row">
                <div class="col-md-6 border-right">
                    <h5 class="text-green border-bottom pb-2 mb-3">Login & Contact Information</h5>
                    <div class="form-group mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" class="form-control border-success" id="fullname" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled title="Email cannot be changed">
                        <small class="text-muted">Email is used for login and cannot be modified.</small>
                    </div>
                    <div class="form-group mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control border-success" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" placeholder="e.g. 08012345678" required>
                    </div>
                </div>
                
                <?php if ($role === 'student' && $student_data): ?>
                <div class="col-md-6">
                    <h5 class="text-green border-bottom pb-2 mb-3">Academic Information</h5>
                    <div class="form-group mb-3">
                        <label for="matric_no" class="form-label">Matric Number</label>
                        <input type="text" class="form-control border-success" id="matric_no" name="matric_no" value="<?php echo htmlspecialchars($student_data['matric_no']); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="course" class="form-label">Course of Study</label>
                        <input type="text" class="form-control border-success" id="course" name="course" value="<?php echo htmlspecialchars($student_data['course_of_study']); ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="level" class="form-label">Current Level</label>
                        <select class="form-control border-success" id="level" name="level" required>
                            <option value="100" <?php echo ($student_data['level'] == '100') ? 'selected' : ''; ?>>100 Level</option>
                            <option value="200" <?php echo ($student_data['level'] == '200') ? 'selected' : ''; ?>>200 Level</option>
                            <option value="300" <?php echo ($student_data['level'] == '300') ? 'selected' : ''; ?>>300 Level</option>
                            <option value="400" <?php echo ($student_data['level'] == '400') ? 'selected' : ''; ?>>400 Level</option>
                            <option value="500" <?php echo ($student_data['level'] == '500') ? 'selected' : ''; ?>>500 Level</option>
                        </select>
                    </div>
                </div>
                <?php else: ?>
                <div class="col-md-6">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        You are logged in as <strong><?php echo strtoupper($role); ?></strong>. Basic info can be updated here.
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <hr class="my-4">
            
            <div class="text-right">
                <button type="submit" class="btn btn-green btn-lg px-5 shadow-sm" id="submitBtn">
                    <i class="fas fa-check-circle mr-2"></i> Update Profile
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        fullname: document.getElementById('fullname').value,
        phone: document.getElementById('phone').value
    };

    // Add student fields if present
    if (document.getElementById('matric_no')) {
        formData.matric_no = document.getElementById('matric_no').value;
        formData.course = document.getElementById('course').value;
        formData.level = document.getElementById('level').value;
    }

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';

    fetch('<?php echo BASE_URL; ?>api/update_profile.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Profile Updated!',
                text: data.message,
                confirmButtonColor: '#28a745'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error', data.error, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Update Profile';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Update Profile';
    });
});
</script>

<?php
include '../includes/footer.php';
?>
