<?php
session_start();
require_once '../includes/db.php';

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../login.php");
    exit();
}

// Check if ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: all_users.php?error=invalid_id");
    exit();
}

$user_id = (int)$_GET['id'];

// Prevent admin from deleting themselves
if ($user_id == $_SESSION['user_id']) {
    header("Location: all_users.php?error=cannot_delete_self");
    exit();
}

try {
    // Check if user exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $checkStmt->execute([$user_id]);
    
    if (!$checkStmt->fetch()) {
        header("Location: all_users.php?error=user_not_found");
        exit();
    }
    
    // Delete the user
    $deleteStmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $deleteStmt->execute([$user_id]);
    
    header("Location: all_users.php?success=user_deleted");
    exit();
    
} catch (PDOException $e) {
    error_log("Delete user error: " . $e->getMessage());
    header("Location: all_users.php?error=delete_failed");
    exit();
}
?>