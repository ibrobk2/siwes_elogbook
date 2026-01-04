<?php
// Admin tool to add a new user
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-green text-white">
        <h4 class="mb-0"><i class="fas fa-user-plus mr-2"></i>Add New System User</h4>
    </div>
    <div class="card-body p-4">
        <form id="addUserForm">
            <div class="row">
                <div class="col-md-6 border-right">
                    <h5 class="text-green border-bottom pb-2 mb-3">Basic Information</h5>
                    <div class="form-group mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" class="form-control border-success" id="fullname" name="fullname" placeholder="Enter full name" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control border-success" id="email" name="email" placeholder="Enter email" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control border-success" id="phone" name="phone" placeholder="e.g. 08012345678" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="text" class="form-control border-success" id="password" name="password" value="<?php echo substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8); ?>" required title="Click to edit or use generated password">
                        <small class="text-muted">A random password has been generated. You can change it.</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="text-green border-bottom pb-2 mb-3">Role & Access</h5>
                    <div class="form-group mb-3">
                        <label for="role" class="form-label">System Role</label>
                        <select class="form-control border-success" id="role" name="role" required onchange="toggleStudentFields()">
                            <option value="industry_supervisor">Industry Supervisor</option>
                            <option value="institution_supervisor">Institutional Supervisor</option>
                            <option value="admin">System Admin</option>
                            <option value="student">Student</option>
                        </select>
                    </div>

                    <div id="studentFields" style="display:none;">
                        <div class="form-group mb-3">
                            <label for="matric_no" class="form-label">Matric Number</label>
                            <input type="text" class="form-control border-success" id="matric_no" name="matric_no" placeholder="e.g. U12CS1001">
                        </div>
                        <div class="form-group mb-3">
                            <label for="course" class="form-label">Course of Study</label>
                            <input type="text" class="form-control border-success" id="course" name="course" placeholder="e.g. Computer Science">
                        </div>
                        <div class="form-group mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-control border-success" id="level" name="level">
                                <option value="100">100 Level</option>
                                <option value="200">200 Level</option>
                                <option value="300">300 Level</option>
                                <option value="400">400 Level</option>
                                <option value="500">500 Level</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-right">
                <button type="submit" class="btn btn-green btn-lg px-5 shadow-sm" id="submitBtn">
                    <i class="fas fa-save mr-2"></i> Create User Account
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleStudentFields() {
    const role = document.getElementById('role').value;
    const studentFields = document.getElementById('studentFields');
    studentFields.style.display = (role === 'student') ? 'block' : 'none';
    
    if (role === 'student') {
        document.getElementById('course').required = true;
        document.getElementById('level').required = true;
    } else {
        document.getElementById('course').required = false;
        document.getElementById('level').required = false;
    }
}

document.getElementById('addUserForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        fullname: document.getElementById('fullname').value,
        email: document.getElementById('email').value,
        phone: document.getElementById('phone').value,
        matric_no: document.getElementById('matric_no').value,
        password: document.getElementById('password').value,
        role: document.getElementById('role').value,
        course: document.getElementById('course').value,
        level: document.getElementById('level').value
    };

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';

    fetch('<?php echo BASE_URL; ?>api/admin/create_user.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'User Created!',
                text: data.message,
                confirmButtonColor: '#28a745'
            }).then(() => {
                window.location.href = 'manage_users.php';
            });
        } else {
            Swal.fire('Error', data.error, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save mr-2"></i> Create User Account';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save mr-2"></i> Create User Account';
    });
});
</script>

<?php
include '../../includes/footer.php';
?>
