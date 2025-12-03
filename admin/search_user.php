<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}
include '../includes/navbar.php';

$user = null;
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search User - Admin</title>
    <link rel="stylesheet" href="../assets/css/search.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🔍 Search User by Username</h2>
        <p>Enter a username to find user details</p>
    </div>

    <form method="post" class="search-form">
        <div class="input-group">
            <input type="text" name="username" placeholder="Enter username..." required>
        </div>
        <button type="submit" class="search-btn">Search</button>
    </form>

    <div class="result-section">
        <?php if ($user): ?>
            <div class="result-box">
                <div class="result-item">
                    <div class="icon">🆔</div>
                    <div class="label">ID:</div>
                    <div class="value"><?= $user['id'] ?></div>
                </div>
                <div class="result-item">
                    <div class="icon">👤</div>
                    <div class="label">Username:</div>
                    <div class="value"><?= htmlspecialchars($user['username']) ?></div>
                </div>
                <div class="result-item">
                    <div class="icon">🏷️</div>
                    <div class="label">Role:</div>
                    <div class="value">
                        <span class="role-badge role-<?= strtolower($user['role']) ?>">
                            <?= htmlspecialchars($user['role']) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
            <p class="no-result">❌ No user found with that username</p>
        <?php endif; ?>
    </div>

    <a href="dashboard.php" class="btn-back">← Back to Admin Dashboard</a>
</div>
</body>
</html>