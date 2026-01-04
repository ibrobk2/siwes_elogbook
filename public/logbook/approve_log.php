<?php
// Approve log page for supervisors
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
        <h4 class="mb-0"><i class="fas fa-check-double mr-2"></i>Logbook Approval Panel</h4>
        <span class="badge badge-light" id="logCount">0 Logs</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Date</th>
                        <th>Student Details</th>
                        <th>Activity Summary</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="logsToApproveBody">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-green mb-2"></i>
                            <p>Loading pending logs...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchLogs();
});

function fetchLogs() {
    fetch('<?php echo BASE_URL; ?>api/get_assigned_logs.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('logsToApproveBody');
            const countBadge = document.getElementById('logCount');
            
            if (data.success) {
                tbody.innerHTML = '';
                countBadge.innerText = data.logs.length + ' Logs';
                
                if (data.logs.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="fas fa-check-circle fa-4x mb-3 text-green"></i><br>All caught up! No logs pending approval.</td></tr>';
                    return;
                }

                data.logs.forEach(log => {
                    const statusClass = {
                        'pending': 'badge-warning',
                        'approved': 'badge-success',
                        'rejected': 'badge-danger'
                    }[log.status];

                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="font-weight-bold text-green">${log.activity_date}</td>
                        <td>
                            <div>${log.student_name}</div>
                            <small class="text-muted">${log.matric_no}</small>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 300px;">
                                ${log.activity_description}
                            </div>
                            ${log.attachment ? `<a href="<?php echo BASE_URL; ?>public/assets/uploads/${log.attachment}" target="_blank" class="badge badge-info"><i class="fas fa-paperclip"></i> View Evidence</a>` : ''}
                        </td>
                        <td><span class="badge ${statusClass}">${log.status.toUpperCase()}</span></td>
                        <td>
                            <div class="btn-group btn-group-sm shadow-sm">
                                <button class="btn btn-outline-success" onclick="processLog(${log.id}, 'approved')" title="Approve">
                                    <i class="fas fa-check"></i>
                                </button>
                                <button class="btn btn-outline-danger" onclick="processLog(${log.id}, 'rejected')" title="Reject">
                                    <i class="fas fa-times"></i>
                                </button>
                                <button class="btn btn-outline-secondary" onclick="viewLog(${log.id})" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.error}</td></tr>`;
            }
        });
}

function processLog(id, status) {
    const title = status === 'approved' ? 'Approve Log' : 'Reject Log';
    const confirmButtonColor = status === 'approved' ? '#28a745' : '#dc3545';

    Swal.fire({
        title: title,
        text: "Add a comment (optional):",
        input: 'textarea',
        inputPlaceholder: 'Write your feedback here...',
        showCancelButton: true,
        confirmButtonColor: confirmButtonColor,
        confirmButtonText: status.charAt(0).toUpperCase() + status.slice(1),
        cancelButtonColor: '#secondary'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?php echo BASE_URL; ?>api/approve_log_process.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    log_id: id,
                    status: status,
                    comment: result.value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    fetchLogs();
                } else {
                    Swal.fire('Error', data.error, 'error');
                }
            });
        }
    });
}

function viewLog(id) {
    // Reusing the get_log_details.php API
    fetch('<?php echo BASE_URL; ?>api/get_log_details_admin.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const log = data.log;
                Swal.fire({
                    title: '<span class="text-green">Log Details</span>',
                    html: `
                        <div class="text-left">
                            <p><strong>Student:</strong> ${log.student_name} (${log.matric_no})</p>
                            <p><strong>Programme:</strong> ${log.course_of_study} | <strong>Level:</strong> ${log.level}</p>
                            <hr>
                            <p><strong>Date:</strong> ${log.activity_date}</p>
                            <p><strong>Activity:</strong> ${log.activity_title}</p>
                            <hr>
                            <p><strong>Description:</strong></p>
                            <div class="bg-light p-3 border rounded">${log.activity_description}</div>
                        </div>
                    `,
                    confirmButtonColor: '#28a745'
                });
            }
        });
}
</script>

<?php
include '../../includes/footer.php';
?>
