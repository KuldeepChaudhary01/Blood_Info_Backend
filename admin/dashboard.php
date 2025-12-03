<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Blood Report System</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container">
    <div class="website-header">
        <div class="brand-container">
            <div class="brand-icon">🩸</div>
            <h1>Blood Info</h1>
            <p class="brand-subtitle">Healthcare Information System</p>
        </div>
    </div>

    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="dashboard-icon">👨‍⚕️</div>
                <div class="header-content">
                    <h2>Admin Dashboard</h2>
                    <p>Welcome, <strong><?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Admin'; ?></strong> (Role: ADMIN)</p>
                </div>
            </div>
            <div class="header-right">
                <form action="../auth/logout.php" method="post">
                    <button type="submit" class="btn btn-logout-top">🚪 Logout</button>
                </form>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">➕</div>
                <h3>Add New User</h3>
                <p>Create a new user account for the blood report system</p>
                <a href="add_user.php" class="btn btn-primary">Add New User</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">👥</div>
                <h3>View All Users</h3>
                <p>Browse and manage all registered users in the system</p>
                <a href="all_users.php" class="btn btn-info">View All Users</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">🔍</div>
                <h3>Search User</h3>
                <p>Find specific user accounts by username</p>
                <a href="search_user.php" class="btn btn-secondary">Search by Username</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>