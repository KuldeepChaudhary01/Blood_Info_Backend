<?php
session_start();
require_once '../includes/db.php';
include '../includes/navbar.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

$stmt = $conn->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Users - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/all_users.css">
</head>
<body>
<div class="container">


    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="dashboard-icon">👥</div>
                <div>
                    <h2>All Users</h2>
                    <p>Manage system users and their roles</p>
                </div>
            </div>
            <div class="header-right">
                <a href="add_user.php" class="btn btn-add-user">➕ Add New User</a>
            </div>
        </div>

        <div class="users-section">
            <div class="users-stats">
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-info">
                        <h3><?= count($users) ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👑</div>
                    <div class="stat-info">
                        <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'ADMIN')) ?></h3>
                        <p>Admins</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📰</div>
                    <div class="stat-info">
                        <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'REPORTER')) ?></h3>
                        <p>Reporters</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📱</div>
                    <div class="stat-info">
                        <h3><?= count(array_filter($users, fn($u) => $u['role'] === 'QR_GENERATOR')) ?></h3>
                        <p>QR Generators</p>
                    </div>
                </div>
            </div>

            <div class="users-table-container">
                <div class="table-header">
                    <h3>📋 User Directory</h3>
                    <div class="table-actions">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search users..." />
                            <span class="search-icon">🔍</span>
                        </div>
                    </div>
                </div>

                <div class="modern-table-wrapper">
                    <table class="modern-table" id="usersTable">
                        <thead>
                            <tr>
                                <th>
                                    <div class="th-content">
                                        <span class="th-icon">🆔</span>
                                        <span>ID</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-content">
                                        <span class="th-icon">👤</span>
                                        <span>Username</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-content">
                                        <span class="th-icon">🏷️</span>
                                        <span>Role</span>
                                    </div>
                                </th>
                                <th>
                                    <div class="th-content">
                                        <span class="th-icon">⚙️</span>
                                        <span>Actions</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr class="user-row">
                                    <td>
                                        <div class="user-id">
                                            <span class="id-badge"><?= htmlspecialchars($user['id']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <div class="user-avatar">
                                                <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                            </div>
                                            <span class="username"><?= htmlspecialchars($user['username']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="role-badge role-<?= strtolower($user['role']) ?>">
                                            <?php
                                            $roleIcons = [
                                                'ADMIN' => '👑',
                                                'REPORTER' => '📰',
                                                'QR_GENERATOR' => '📱'
                                            ];
                                            echo $roleIcons[$user['role']] ?? '👤';
                                            ?>
                                            <span><?= htmlspecialchars($user['role']) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn-action btn-edit" onclick="editUser(<?= $user['id'] ?>)">
                                                ✏️ Edit
                                            </button>
                                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                <button class="btn-action btn-delete" onclick="deleteUser(<?= $user['id'] ?>)">
                                                    🗑️ Delete
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="page-actions">
                <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#usersTable tbody tr');
    
    rows.forEach(row => {
        const username = row.cells[1].textContent.toLowerCase();
        const role = row.cells[2].textContent.toLowerCase();
        const id = row.cells[0].textContent.toLowerCase();
        
        if (username.includes(searchTerm) || role.includes(searchTerm) || id.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Action functions (you can implement these based on your requirements)
function editUser(userId) {
    // Implement edit functionality
    console.log('Edit user:', userId);
    // You can redirect to edit page or show modal
    window.location.href = `edit_user.php?id=${userId}`;
}

function deleteUser(userId) {
    // Implement delete functionality
    if (confirm('Are you sure you want to delete this user?')) {
        console.log('Delete user:', userId);
        // You can make an AJAX call or redirect to delete handler
        window.location.href = `delete_user.php?id=${userId}`;
    }
}
</script>
</body>
</html>