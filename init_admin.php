<?php
require_once __DIR__ . "/includes/db.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT); // Use bcrypt
$role = "ADMIN";

// Check if admin already exists
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);

if ($stmt->rowCount() > 0) {
    echo "Admin user already exists.";
} else {
    $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $insert->execute([$username, $password, $role]);
    echo "Admin user created successfully.";
}
?>
