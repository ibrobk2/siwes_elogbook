<?php
// View logs page for students
require_once '../../config/config.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

include '../../includes/header.php';
include '../../includes/sidebar.php';
?>

<div class="card shadow">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-list-alt mr-2"></i>My Logbook Entries</h4>
        <a href="add_log.php" class="btn btn-light btn-sm"><i class="fas fa-plus mr-1"></i> Add New</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="logsTable">
                <thead class="thead-light">
                    <tr>
                        <th><i class="fas fa-calendar-day mr-1"></i> Date</th>
                        <th><i class="fas fa-tasks mr-1"></i> Activity Description</th>
                        <th><i class="fas fa-info-circle mr-1"></i> Status</th>
                        <th><i class="fas fa-tools mr-1"></i> Actions</th>
                    </tr>
                </thead>
                <tbody id="logsBody">
                    <tr>
                        <td colspan="4" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-primary mb-2"></i>
                            <p>Loading your logs...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('<?php echo BASE_URL; ?>api/get_logs.php')
    .then(response => response.json())
    .then(data => {
        const tbody = document.getElementById('logsBody');
        tbody.innerHTML = '';
        
        if (data.logs && data.logs.length > 0) {
            data.logs.forEach(log => {
                let statusBadge = '';
                switch(log.status) {
                    case 'approved':
                        statusBadge = '<span class="badge badge-success"><i class="fas fa-check mr-1"></i> Approved</span>';
                        break;
                    case 'rejected':
                        statusBadge = '<span class="badge badge-danger"><i class="fas fa-times mr-1"></i> Rejected</span>';
                        break;
                    default:
                        statusBadge = '<span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Pending</span>';
                }

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="font-weight-bold text-green">${log.activity_date}</td>
                    <td>${log.activity_description.substring(0, 50)}${log.activity_description.length > 50 ? '...' : ''}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="btn-group btn-group-sm shadow-sm">
                            <button class="btn btn-outline-success" onclick="viewLog(${log.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${log.status === 'pending' ? `
                                <a href="edit_log.php?id=${log.id}" class="btn btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>` : ''}
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted"><i class="fas fa-folder-open fa-3x mb-3 text-green"></i><br>No logs found. Start by adding a new one!</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('logsBody').innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Failed to load logs: ' + error.message + '. Please try again later.</td></tr>';
    });
});

function viewLog(id) {
    Swal.fire({
        title: 'Loading...',
        didOpen: () => {
            Swal.showLoading()
        }
    });

    fetch('<?php echo BASE_URL; ?>api/get_log_details.php?id=' + id)
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const log = data.log;
            let attachmentHtml = log.attachment ? 
                `<hr><p><strong><i class="fas fa-paperclip mr-2"></i>Attachment:</strong> <a href="<?php echo BASE_URL; ?>public/assets/uploads/${log.attachment}" target="_blank" class="btn btn-sm btn-outline-success">View File</a></p>` : 
                '';
            
            Swal.fire({
                title: '<span class="text-green"><i class="fas fa-book mr-2"></i>Log Details</span>',
                html: `
                    <div class="text-left">
                        <p><strong><i class="fas fa-calendar-alt mr-2"></i>Date:</strong> ${log.activity_date}</p>
                        <p><strong><i class="fas fa-info-circle mr-2"></i>Status:</strong> ${log.status.toUpperCase()}</p>
                        <hr>
                        <p><strong><i class="fas fa-tasks mr-2"></i>Activity:</strong></p>
                        <div class="p-3 bg-light border rounded" style="max-height: 200px; overflow-y: auto;">
                            ${log.activity_description}
                        </div>
                        ${attachmentHtml}
                    </div>
                `,
                confirmButtonColor: '#28a745',
                confirmButtonText: 'Close'
            });
        } else {
            Swal.fire('Error', data.error || 'Failed to fetch details', 'error');
        }
    })
    .catch(err => {
        Swal.fire('Error', 'An unexpected error occurred: ' + err.message, 'error');
    });
}
</script>

<?php
include '../../includes/footer.php';
?>
