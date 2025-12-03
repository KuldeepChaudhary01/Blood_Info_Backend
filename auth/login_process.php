<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Valid user
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'ADMIN') {
            header("Location: ../admin/dashboard.php");
        } elseif ($user['role'] === 'REPORTER') {
            header("Location: ../reporter/dashboard.php");
        } elseif ($user['role'] === 'QR_GENERATOR') {
            header("Location: ../qr/dashboard.php");
        } else {
            $_SESSION['error'] = "Unauthorized role";
            header("Location: ../login.php");
        }
    } else {
        $_SESSION['error'] = "Invalid username or password";
        header("Location: ../login.php");
    }
    exit();
}
