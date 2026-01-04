<?php
// Assign Supervisors page for admins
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
    <div class="card-header bg-green text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-link mr-2"></i>Assign Supervisors</h4>
        <span class="badge badge-light" id="studentCount">0 Students</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Student Name (Matric)</th>
                        <th>Industry Supervisor</th>
                        <th>Institution Supervisor</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="assignmentTableBody">
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-green mb-2"></i>
                            <p>Loading assessment data...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let industrySupervisors = [];
let institutionSupervisors = [];
let activeSessionId = null;

document.addEventListener('DOMContentLoaded', function() {
    fetchAssignmentData();
});

function fetchAssignmentData() {
    fetch('<?php echo BASE_URL; ?>api/admin/get_assignment_data.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                industrySupervisors = data.industry_supervisors;
                institutionSupervisors = data.institution_supervisors;
                activeSessionId = data.session_id;
                
                const tbody = document.getElementById('assignmentTableBody');
                const countBadge = document.getElementById('studentCount');
                tbody.innerHTML = '';
                countBadge.innerText = data.students.length + ' Students';

                if (data.students.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">No students found.</td></tr>';
                    return;
                }

                data.students.forEach(student => {
                    const tr = document.createElement('tr');
                    
                    let industryOptions = '<option value="">Select Industry Supervisor</option>';
                    industrySupervisors.forEach(sup => {
                        const selected = (student.industry_supervisor_id == sup.id) ? 'selected' : '';
                        industryOptions += `<option value="${sup.id}" ${selected}>${sup.fullname}</option>`;
                    });

                    let institutionOptions = '<option value="">Select Institution Supervisor</option>';
                    institutionSupervisors.forEach(sup => {
                        const selected = (student.institution_supervisor_id == sup.id) ? 'selected' : '';
                        institutionOptions += `<option value="${sup.id}" ${selected}>${sup.fullname}</option>`;
                    });

                    tr.innerHTML = `
                        <td>
                            <div class="font-weight-bold">${student.fullname}</div>
                            <small class="text-muted d-block">${student.matric_no}</small>
                            <small class="text-green">${student.course_of_study} - ${student.level} Lvl</small>
                        </td>
                        <td>
                            <select class="form-control form-control-sm border-success" id="ind_${student.id}">
                                ${industryOptions}
                            </select>
                        </td>
                        <td>
                            <select class="form-control form-control-sm border-primary" id="inst_${student.id}">
                                ${institutionOptions}
                            </select>
                        </td>
                        <td>
                            <button class="btn btn-green btn-sm shadow-sm" onclick="saveAssignment(${student.id})">
                                <i class="fas fa-save"></i> Save
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                Swal.fire('Error', data.error, 'error');
            }
        });
}

function saveAssignment(studentId) {
    const industryId = document.getElementById('ind_' + studentId).value;
    const institutionId = document.getElementById('inst_' + studentId).value;

    if (!industryId || !institutionId) {
        Swal.fire('Wait!', 'Please select both supervisors.', 'warning');
        return;
    }

    fetch('<?php echo BASE_URL; ?>api/admin/assign_supervisor.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            student_id: studentId,
            industry_supervisor_id: industryId,
            institution_supervisor_id: institutionId,
            session_id: activeSessionId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Assigned!',
                text: 'Supervisors have been successfully linked to the student.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        } else {
            Swal.fire('Error', data.error, 'error');
        }
    });
}
</script>

<?php
include '../../includes/footer.php';
?>
