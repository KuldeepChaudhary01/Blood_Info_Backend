<?php
session_start();
$redirect = $_GET['redirect'] ?? '';

// Handle error messages
$error_message = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'invalid_credentials':
            $error_message = 'Invalid username or password. Please try again.';
            break;
        case 'empty_fields':
            $error_message = 'Please fill in all required fields.';
            break;
        case 'system_error':
            $error_message = 'A system error occurred. Please try again later.';
            break;
        case 'invalid_request':
            $error_message = 'Invalid request. Please try again.';
            break;
        case 'access_denied':
            $error_message = 'Access denied. Please log in to continue.';
            break;
        default:
            $error_message = 'An error occurred. Please try again.';
    }
}

// Handle success messages
$success_message = '';
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'logout':
            $success_message = 'You have been successfully logged out.';
            break;
        case 'registered':
            $success_message = 'Registration successful! Please log in.';
            break;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css"> 
    <style>
        .alert {
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .alert-error {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .alert-success {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        .alert-icon {
            font-size: 16px;
        }
        .form-group.error input {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
    </style>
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
    <div class="login-wrapper">
        <div class="login-card <?php echo $error_message ? 'shake' : ''; ?>">
            <div class="login-header">
                <div class="card-icon">🔐</div>
                <h2>Login</h2>
                <p>Access your dashboard by entering your credentials</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <span class="alert-icon">❌</span>
                    <span><?php echo htmlspecialchars($error_message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <span class="alert-icon">✅</span>
                    <span><?php echo htmlspecialchars($success_message); ?></span>
                </div>
            <?php endif; ?>

            <form action="process_login.php" method="POST" class="login-form">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">

                <div class="form-group <?php echo (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials') ? 'error' : ''; ?>">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" 
                           value="<?php echo isset($_GET['username']) ? htmlspecialchars($_GET['username']) : ''; ?>" 
                           required>
                </div>

                <div class="form-group <?php echo (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials') ? 'error' : ''; ?>">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    🚀 Login
                </button>
            </form>

            <div class="login-footer">
                <p class="help-text">
                    <small>Having trouble? Contact your system administrator.</small>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-hide success messages after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.remove();
            }, 300);
        }, 5000);
    }
    
    // Focus on username field if it's empty, otherwise focus on password
    const usernameField = document.getElementById('username');
    const passwordField = document.getElementById('password');
    
    if (usernameField.value === '') {
        usernameField.focus();
    } else {
        passwordField.focus();
    }
});
</script>

</body>
</html>