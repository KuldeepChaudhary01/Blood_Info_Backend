<?php
$host = 'localhost';
$dbname = 'blood_report'; // Make sure this matches your DB name
$username = 'root';
$password = ''; // WAMP uses empty password by default

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Enable PDO error mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
