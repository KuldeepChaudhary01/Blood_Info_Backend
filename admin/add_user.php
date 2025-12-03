<?php
session_start();
require_once '../includes/db.php';
include '../includes/navbar.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];

    // Validation
    if (empty($username) || empty($password) || empty($role)) {
        $message = "All fields are required!";
        $messageType = "error";
    } elseif (strlen($username) < 3) {
        $message = "Username must be at least 3 characters long!";
        $messageType = "error";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters long!";
        $messageType = "error";
    } else {
        // Check if username exists (PDO)
        $checkStmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $checkStmt->execute([$username]);

        if ($checkStmt->rowCount() > 0) {
            $message = "Username already exists! Please choose a different username.";
            $messageType = "error";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $hashedPassword, $role])) {
                $message = "User created successfully! You can now create another user or go back to the dashboard.";
                $messageType = "success";
                // Clear form data after successful creation
                $_POST = array();
            } else {
                $message = "Error creating user! Please try again.";
                $messageType = "error";
            }
        }
    }
}

// Get current user stats for display
$statsStmt = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$roleStats = $statsStmt->fetchAll(PDO::FETCH_KEY_PAIR);
$totalUsers = array_sum($roleStats);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add User - Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/add_user.css">
</head>
<body>
<div class="container">
    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="dashboard-icon">➕</div>
                <div>
                    <h2>Add New User</h2>
                    <p>Create a new user account for the system</p>
                </div>
            </div>
            <div class="header-right">
                <a href="all_users.php" class="btn btn-secondary">👥 View All Users</a>
            </div>
        </div>

        <!-- Current Stats Overview -->
        <div class="users-stats">
            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3><?= $totalUsers ?></h3>
                    <p>Total Users</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👑</div>
                <div class="stat-info">
                    <h3><?= $roleStats['ADMIN'] ?? 0 ?></h3>
                    <p>Admins</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📰</div>
                <div class="stat-info">
                    <h3><?= $roleStats['REPORTER'] ?? 0 ?></h3>
                    <p>Reporters</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📱</div>
                <div class="stat-info">
                    <h3><?= $roleStats['QR_GENERATOR'] ?? 0 ?></h3>
                    <p>QR Generators</p>
                </div>
            </div>
        </div>

        <!-- Add User Form Section -->
        <div class="form-section">
            <div class="form-header">
                <h3>📝 User Information</h3>
                <p>Fill in the details below to create a new user account</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?= $messageType ?>">
                    <div class="alert-icon">
                        <?= $messageType === 'success' ? '✅' : '❌' ?>
                    </div>
                    <div class="alert-content">
                        <strong><?= $messageType === 'success' ? 'Success!' : 'Error!' ?></strong>
                        <p><?= htmlspecialchars($message) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <form method="post" class="user-form" id="addUserForm">
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="username" class="form-label">
                                <span class="label-icon">👤</span>
                                <span class="label-text">Username</span>
                                <span class="required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <input type="text" 
                                       id="username" 
                                       name="username" 
                                       class="form-input" 
                                       placeholder="Enter username (min 3 characters)"
                                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                       required>
                                <span class="input-icon">👤</span>
                            </div>
                            <div class="form-help">Username must be at least 3 characters long</div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">
                                <span class="label-icon">🔒</span>
                                <span class="label-text">Password</span>
                                <span class="required">*</span>
                            </label>
                            <div class="input-wrapper">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="form-input" 
                                       placeholder="Enter secure password (min 6 characters)"
                                       required>
                                <span class="input-icon">🔒</span>
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <span id="toggleIcon">👁️</span>
                                </button>
                            </div>
                            <div class="form-help">Password must be at least 6 characters long</div>
                        </div>

                        <div class="form-group">
                            <label for="role" class="form-label">
                                <span class="label-icon">🏷️</span>
                                <span class="label-text">User Role</span>
                                <span class="required">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select id="role" name="role" class="form-select" required>
                                    <option value="">Select a role...</option>
                                    <option value="REPORTER" <?= (($_POST['role'] ?? '') === 'REPORTER') ? 'selected' : '' ?>>
                                        📰 REPORTER - Can create and manage reports
                                    </option>
                                    <option value="QR_GENERATOR" <?= (($_POST['role'] ?? '') === 'QR_GENERATOR') ? 'selected' : '' ?>>
                                        📱 QR GENERATOR - Can generate QR codes
                                    </option>
                                    <option value="ADMIN" <?= (($_POST['role'] ?? '') === 'ADMIN') ? 'selected' : '' ?>>
                                        👑 ADMIN - Full system access
                                    </option>
                                </select>
                                <span class="select-icon">🏷️</span>
                            </div>
                            <div class="form-help">Choose the appropriate role for this user</div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <span class="btn-icon">➕</span>
                            <span>Create User</span>
                        </button>
                        <button type="reset" class="btn btn-secondary-outline" onclick="clearForm()">
                            <span class="btn-icon">🔄</span>
                            <span>Clear Form</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Role Information Cards -->
        <div class="role-info-section">
            <div class="section-header">
                <h3>📋 Role Permissions</h3>
                <p>Understanding different user roles and their capabilities</p>
            </div>
            
            <div class="role-cards">
                <div class="role-card">
                    <div class="role-card-header">
                        <span class="role-card-icon">📰</span>
                        <h4>Reporter</h4>
                    </div>
                    <div class="role-card-body">
                        <ul>
                            <li>Create and edit reports</li>
                            <li>View assigned content</li>
                            <li>Basic dashboard access</li>
                        </ul>
                    </div>
                </div>

                <div class="role-card">
                    <div class="role-card-header">
                        <span class="role-card-icon">📱</span>
                        <h4>QR Generator</h4>
                    </div>
                    <div class="role-card-body">
                        <ul>
                            <li>Generate QR codes</li>
                            <li>Manage QR campaigns</li>
                            <li>View QR analytics</li>
                        </ul>
                    </div>
                </div>

                <div class="role-card">
                    <div class="role-card-header">
                        <span class="role-card-icon">👑</span>
                        <h4>Administrator</h4>
                    </div>
                    <div class="role-card-body">
                        <ul>
                            <li>Full system access</li>
                            <li>User management</li>
                            <li>System configuration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-actions">
            <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
        </div>
    </div>
</div>
<script>
// Password toggle functionality
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = '👁️';
    }
}

// Clear form functionality
function clearForm() {
    document.getElementById('addUserForm').reset();
    
    // Clear any error states
    const inputs = document.querySelectorAll('.form-input, .form-select');
    inputs.forEach(input => {
        input.style.borderColor = 'rgba(102, 126, 234, 0.2)';
    });
}

// Form validation
document.getElementById('addUserForm').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const role = document.getElementById('role').value;
    
    let isValid = true;
    
    // Reset styles
    document.querySelectorAll('.form-input, .form-select').forEach(input => {
        input.style.borderColor = 'rgba(102, 126, 234, 0.2)';
    });
    
    // Username validation
    if (username.length < 3) {
        document.getElementById('username').style.borderColor = '#ef4444';
        isValid = false;
    }
    
    // Password validation
    if (password.length < 6) {
        document.getElementById('password').style.borderColor = '#ef4444';
        isValid = false;
    }
    
    // Role validation
    if (!role) {
        document.getElementById('role').style.borderColor = '#ef4444';
        isValid = false;
    }
    
    if (!isValid) {
        e.preventDefault();
        
        // Show validation message
        const existingAlert = document.querySelector('.alert');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-error';
        alertDiv.innerHTML = `
            <div class="alert-icon">❌</div>
            <div class="alert-content">
                <strong>Validation Error!</strong>
                <p>Please check the form fields and ensure all requirements are met.</p>
            </div>
        `;
        
        const formContainer = document.querySelector('.form-container');
        formContainer.insertBefore(alertDiv, formContainer.firstChild);
        
        // Scroll to alert
        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

// Real-time validation feedback
document.getElementById('username').addEventListener('input', function() {
    const value = this.value.trim();
    if (value.length >= 3) {
        this.style.borderColor = '#10b981';
    } else if (value.length > 0) {
        this.style.borderColor = '#ef4444';
    } else {
        this.style.borderColor = 'rgba(102, 126, 234, 0.2)';
    }
});

document.getElementById('password').addEventListener('input', function() {
    const value = this.value.trim();
    if (value.length >= 6) {
        this.style.borderColor = '#10b981';
    } else if (value.length > 0) {
        this.style.borderColor = '#ef4444';
    } else {
        this.style.borderColor = 'rgba(102, 126, 234, 0.2)';
    }
});

document.getElementById('role').addEventListener('change', function() {
    if (this.value) {
        this.style.borderColor = '#10b981';
    } else {
        this.style.borderColor = 'rgba(102, 126, 234, 0.2)';
    }
});

// Auto-hide success message after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.transition = 'opacity 0.5s ease';
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.remove();
            }, 500);
        }, 5000);
    }
});
</script>
</body>
</html>