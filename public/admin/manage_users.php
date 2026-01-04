<?php
// Manage Users page for admins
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
        <h4 class="mb-0"><i class="fas fa-users mr-2"></i>User Management</h4>
        <a href="add_user.php" class="btn btn-light btn-sm font-weight-bold ml-auto mr-2"><i class="fas fa-plus-circle mr-1"></i> Add New User</a>
        <span class="badge badge-light" id="userCount">0 Users</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <i class="fas fa-spinner fa-spin fa-2x text-green mb-2"></i>
                            <p>Loading users...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    fetchUsers();
});

function fetchUsers() {
    fetch('<?php echo BASE_URL; ?>api/admin/get_users.php')
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('usersTableBody');
            const countBadge = document.getElementById('userCount');
            
            if (data.success) {
                tbody.innerHTML = '';
                countBadge.innerText = data.users.length + ' Users';
                
                if (data.users.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No users found in the system.</td></tr>';
                    return;
                }

                data.users.forEach(user => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${user.id}</td>
                        <td class="font-weight-bold">
                            <div>${user.fullname}</div>
                            ${user.role === 'student' ? `<small class="text-muted">${user.course_of_study} - ${user.level} Lvl</small>` : ''}
                        </td>
                        <td>${user.email}</td>
                        <td>${user.phone || '<span class="text-muted">N/A</span>'}</td>
                        <td><span class="badge badge-info">${user.role.replace('_', ' ').toUpperCase()}</span></td>
                        <td>
                            <button class="btn btn-outline-danger btn-sm" onclick="deleteUser(${user.id}, '${user.fullname}')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${data.error}</td></tr>`;
            }
        })
        .catch(err => {
            document.getElementById('usersTableBody').innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">Error loading users.</td></tr>`;
        });
}

function deleteUser(id, name) {
    Swal.fire({
        title: 'Are you sure?',
        text: `You are about to delete ${name}. This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#28a745',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('<?php echo BASE_URL; ?>api/admin/delete_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'User has been removed.',
                        confirmButtonColor: '#28a745'
                    });
                    fetchUsers();
                } else {
                    Swal.fire('Error', data.error, 'error');
                }
            })
            .catch(err => {
                Swal.fire('Error', 'An unexpected error occurred.', 'error');
            });
        }
    });
}
</script>

<?php
include '../../includes/footer.php';
?>
