<?php
session_start();
require_once 'includes/db.php';

if (!isset($_GET['person_id'])) {
    die("❌ Invalid access: person_id missing.");
}

$qrKey = $_GET['person_id'];

// Step 1: Check if the person exists using qr_code_key
$stmt = $conn->prepare("SELECT id FROM person_details WHERE qr_code_key = ?");
$stmt->execute([$qrKey]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$person) {
    die("❌ Invalid QR Code or person not found.");
}

$personId = $person['id'];

// Step 2: Check if the user is already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'REPORTER') {
        header("Location: reporter/report_options.php?person_id=$personId");
    } else {
        header("Location: public_view/view_report.php?person_id=$personId");
    }
    exit();
}

// Step 3: User not logged in → send to login with redirect
$redirectUrl = "route_qr.php?person_id=$qrKey";
header("Location: login.php?redirect=" . urlencode($redirectUrl));
exit();
