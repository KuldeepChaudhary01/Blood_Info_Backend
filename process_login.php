<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? '';

    // Check for empty fields
    if (empty($username) || empty($password)) {
        header("Location: login.php?error=empty_fields&redirect=" . urlencode($redirect));
        exit();
    }

    try {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Check for redirect parameter
            if ($redirect) {
                header("Location: " . $redirect);
                exit();
            }

            // Default redirect based on role
            switch ($user['role']) {
                case 'ADMIN':
                    header("Location: admin/dashboard.php");
                    break;
                case 'REPORTER':
                    header("Location: reporter/dashboard.php");
                    break;
                case 'QR_GENERATOR':
                    header("Location: qr/dashboard.php");
                    break;
                default:
                    header("Location: login.php?error=invalid_role");
            }
            exit();
        } else {
            // Invalid credentials - redirect back to login with error and preserve username
            header("Location: login.php?error=invalid_credentials&username=" . urlencode($username) . "&redirect=" . urlencode($redirect));
            exit();
        }
        
    } catch (PDOException $e) {
        // Log the error for debugging
        error_log("Login error: " . $e->getMessage());
        
        // Redirect back to login with system error
        header("Location: login.php?error=system_error&redirect=" . urlencode($redirect));
        exit();
    }
} else {
    // Invalid request method - redirect to login
    header("Location: login.php?error=invalid_request");
    exit();
}
?>