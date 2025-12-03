<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: all_users.php");
    exit();
}

$user_id = (int)$_GET['id'];

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<p class='error'>User not found!</p>";
    exit();
}

// Handle update
$successMessage = $errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username)) {
        $errorMessage = "Username cannot be empty.";
    } else {
        if (!empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
            $stmt->execute([$username, $hashedPassword, $user_id]);
        } else {
            $stmt = $conn->prepare("UPDATE users SET username = ? WHERE id = ?");
            $stmt->execute([$username, $user_id]);
        }

        $successMessage = "User details updated successfully!";
        // Refresh user data
        $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/edit_user.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-wrapper">
            <div class="dashboard-header">
                <div class="header-left">
                    <div class="dashboard-icon">✏️</div>
                    <div>
                        <h2>Edit User</h2>
                        <p>Update username and password</p>
                    </div>
                </div>
            </div>

            <form method="POST" id="editUserForm">
                <?php if ($successMessage): ?>
                    <div class="success">
                        <?= htmlspecialchars($successMessage) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($errorMessage): ?>
                    <div class="error">
                        <?= htmlspecialchars($errorMessage) ?>
                    </div>
                <?php endif; ?>

                <div class="input-wrapper">
                    <label for="username">Username</label>
                    <div style="position: relative;">
                        <input type="text" 
                               name="username" 
                               id="username" 
                               required 
                               value="<?= htmlspecialchars($user['username']) ?>"
                               autocomplete="username">
                        <span class="input-icon">👤</span>
                    </div>
                </div>

                <div class="input-wrapper">
                    <label for="password">New Password</label>
                    <div style="position: relative;">
                        <input type="password" 
                               name="password" 
                               id="password" 
                               placeholder="Enter new password (leave blank to keep unchanged)"
                               autocomplete="new-password">
                        <span class="input-icon">🔒</span>
                    </div>
                </div>

                <button type="submit" id="submitBtn">
                    💾 Update User
                </button>
            </form>

            <div class="page-actions">
                <a href="all_users.php" class="btn btn-back">
                    ← Back to User List
                </a>
            </div>
        </div>
    </div>

    <script>
        // Add form submission loading state
        document.getElementById('editUserForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '⏳ Updating...';
            
            // Re-enable after 3 seconds as fallback
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '💾 Update User';
            }, 3000);
        });

        // Auto-hide success/error messages after 5 seconds
        const alerts = document.querySelectorAll('.success, .error');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }, 5000);
        });

        // Add input validation feedback
        const usernameInput = document.getElementById('username');
        const passwordInput = document.getElementById('password');

        usernameInput.addEventListener('input', function() {
            if (this.value.trim().length < 3) {
                this.style.borderColor = '#ef4444';
            } else {
                this.style.borderColor = '#10b981';
            }
        });

        passwordInput.addEventListener('input', function() {
            if (this.value.length > 0 && this.value.length < 6) {
                this.style.borderColor = '#ef4444';
            } else if (this.value.length >= 6) {
                this.style.borderColor = '#10b981';
            } else {
                this.style.borderColor = 'rgba(102, 126, 234, 0.2)';
            }
        });
    </script>
</body>
</html>