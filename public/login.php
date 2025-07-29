<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Blood Report System</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h2>🔐 Login</h2>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <form action="auth/login_process.php" method="POST">
        <label for="username">👤 Username:</label>
        <input type="text" name="username" required>

        <label for="password">🔑 Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</div>
</body>
</html>
