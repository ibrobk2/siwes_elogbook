<?php
// View Reports page for admins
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
        <h4 class="mb-0"><i class="fas fa-file-invoice mr-2"></i>SIWES Progress Reports</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Student</th>
                        <th>Matric No</th>
                        <th>Course</th>
                        <th>Level</th>
                        <th>Total Logs</th>
                        <th>Latest Activity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="reportsTableBody">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-green mb-2"></i>
                            <p>Calculating reports...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchReports();
});

function fetchReports() {
    fetch('<?php echo BASE_URL; ?>api/admin/get_reports.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('reportsTableBody');
            if (data.success) {
                tbody.innerHTML = '';
                if (data.reports.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No student activity found.</td></tr>';
                    return;
                }

                data.reports.forEach(report => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="font-weight-bold text-green">${report.fullname}</td>
                        <td>${report.matric_no}</td>
                        <td>${report.course_of_study || 'N/A'}</td>
                        <td>${report.level || 'N/A'}</td>
                        <td><span class="badge badge-pill badge-success">${report.total_entries} Entries</span></td>
                        <td>${report.latest_date ? report.latest_date : 'No entries'}</td>
                        <td><span class="badge badge-secondary">${report.status.toUpperCase()}</span></td>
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
