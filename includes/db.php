<?php
// db.php - Elastic Beanstalk friendly DB connection
// Prefer environment variables; fall back to sensible defaults (for local dev only)
$host     = getenv('DB_HOST') ?: 'blood-report-db.c56uoq040vss.ap-south-1.rds.amazonaws.com';
$dbname   = getenv('DB_NAME') ?: 'blood_report';
$username = getenv('DB_USER') ?: 'admin';
$password = getenv('DB_PASS') ?: '369693369Sql'; // remove this before committing

$dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::ATTR_PERSISTENT         => false,
];

try {
    $conn = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // in production you may want to log this instead of show it
    error_log("DB connection error: " . $e->getMessage());
    die("Connection failed. Please contact the administrator.");
}
?>
