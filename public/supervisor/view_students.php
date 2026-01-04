<?php
// View Assigned Students page for supervisors
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['industry_supervisor', 'institution_supervisor'])) {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-green text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-users-cog mr-2"></i>My Assigned Students</h4>
        <span class="badge badge-light" id="studentCount">0 Students</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Student Name</th>
                        <th>Matric No</th>
                        <th>Course</th>
                        <th>Level</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="studentsTableBody">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-green mb-2"></i>
                            <p>Loading your students...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchStudents();
});

function fetchStudents() {
    fetch('<?php echo BASE_URL; ?>api/get_assigned_students.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('studentsTableBody');
            const countBadge = document.getElementById('studentCount');
            
            if (data.success) {
                tbody.innerHTML = '';
                countBadge.innerText = data.students.length + ' Students';
                
                if (data.students.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-user-slash fa-3x mb-3"></i><br>No students have been assigned to you yet.</td></tr>';
                    return;
                }

                data.students.forEach(student => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="font-weight-bold text-green">
                            <div>${student.fullname}</div>
                            <small class="text-muted"><i class="fas fa-phone-alt mr-1"></i>${student.phone || 'N/A'}</small>
                        </td>
                        <td>${student.matric_no}</td>
                        <td>${student.course_of_study || 'N/A'}</td>
                        <td>${student.level || 'N/A'}</td>
                        <td><span class="badge badge-pill badge-outline-success border-success text-success">${student.status.toUpperCase()}</span></td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.error}</td></tr>`;
            }
        });
}
</script>

<?php
include '../../includes/footer.php';
?>
