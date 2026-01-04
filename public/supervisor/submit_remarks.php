<?php
// Submit Remarks/Evaluation page for supervisors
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
    <div class="card-header bg-green text-white">
        <h4 class="mb-0"><i class="fas fa-clipboard-check mr-2"></i>Performance Evaluation & Remarks</h4>
    </div>
    <div class="card-body">
        <form id="evaluationForm">
            <div class="row">
                <div class="col-md-6 border-right">
                    <h5 class="text-green border-bottom pb-2 mb-3">Student Selection</h5>
                    <div class="form-group">
                        <label for="student_id" class="form-label">Select Student</label>
                        <select class="form-control border-success" id="student_id" name="student_id" required>
                            <option value="">-- Choose a student --</option>
                        </select>
                        <small class="text-muted">Only students assigned to you are listed here.</small>
                    </div>
                    
                    <div class="form-group mt-4">
                        <label for="week_no" class="form-label">Evaluation Week/Period</label>
                        <input type="number" class="form-control border-success" id="week_no" name="week_no" min="1" max="52" value="1" required>
                        <small class="text-muted">Week number for this evaluation.</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h5 class="text-green border-bottom pb-2 mb-3">Evaluation Details</h5>
                    <div class="form-group">
                        <label for="performance_score" class="form-label">Performance Score (%)</label>
                        <input type="range" class="custom-range" id="performance_score" name="performance_score" min="0" max="100" value="75" oninput="this.nextElementSibling.value = this.value + '%'">
                        <output class="font-weight-bold text-success d-block text-center mt-2">75%</output>
                    </div>

                    <div class="form-group mt-4">
                        <label for="remarks" class="form-label">Institutional Remarks / Feedback</label>
                        <textarea class="form-control border-success" id="remarks" name="remarks" rows="5" placeholder="Provide detailed feedback on the student's performance..." required></textarea>
                    </div>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="text-right">
                <button type="submit" class="btn btn-green btn-lg px-5 shadow-sm" id="submitBtn">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Evaluation
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchAssignedStudents();
});

function fetchAssignedStudents() {
    fetch('<?php echo BASE_URL; ?>api/get_assigned_students.php')
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('student_id');
            if (data.success) {
                data.students.forEach(student => {
                    const option = document.createElement('option');
                    option.value = student.id;
                    option.textContent = `${student.fullname} (${student.matric_no})`;
                    select.appendChild(option);
                });
            }
        });
}

document.getElementById('evaluationForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        student_id: document.getElementById('student_id').value,
        week_no: document.getElementById('week_no').value,
        performance_score: document.getElementById('performance_score').value,
        remarks: document.getElementById('remarks').value
    };

    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Submitting...';

    fetch('<?php echo BASE_URL; ?>api/submit_evaluation.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Submitted!',
                text: 'The evaluation has been recorded successfully.',
                confirmButtonColor: '#28a745'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error', data.error, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Submit Evaluation';
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i> Submit Evaluation';
    });
});
</script>

<?php
include '../../includes/footer.php';
?>
