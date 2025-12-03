<?php
session_start();
require_once 'includes/db.php';



// ensure person_id present
if (!isset($_GET['person_id']) || empty($_GET['person_id'])) {
    http_response_code(400);
    die("❌ Invalid access: person_id missing.");
}

$qrKey = $_GET['person_id'];

// Step 1: Check if the person exists using qr_code_key
$stmt = $conn->prepare("SELECT id FROM person_details WHERE qr_code_key = ?");
$stmt->execute([$qrKey]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$person) {
    http_response_code(404);
    die("❌ Invalid QR Code or person not found.");
}

$personId = (int)$person['id'];

// Step 2: Decide destination
// If logged in and role is REPORTER -> go to reporter edit/options page
if (isset($_SESSION['user_id'], $_SESSION['role']) && $_SESSION['role'] === 'REPORTER') {
    // Use relative path on same app
    $target = $appBaseUrl . '/reporter/report_options.php?person_id=' . $personId;
    header("Location: " . $target);
    exit();
}

// Otherwise: public read-only view for everyone (no login required)
$target = $appBaseUrl . '/public_view/view_report.php?person_id=' . $personId;
header("Location: " . $target);
exit();
