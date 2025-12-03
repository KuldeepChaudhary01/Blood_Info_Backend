<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'REPORTER') {
    header("Location: ../login.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT id FROM person_details WHERE ph_no = ?");
    $stmt->execute([$phone]);

    if ($stmt->rowCount() > 0) {
        $person = $stmt->fetch(PDO::FETCH_ASSOC);
        header("Location: report_options.php?person_id=" . $person['id']);
        exit();
    } else {
        $error = "❌ No person found with that phone number.";
    }
}

// Include navbar **after** handling redirect
include '../includes/navbar.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reporter Dashboard</title>
    <link rel="stylesheet" href="../assets/css/search.css">
    <script>
        function showLoading() {
            document.getElementById('loading').classList.add('show');
        }

        // Add some interactive feedback
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.querySelector('input[name="phone"]');
            const searchBtn = document.querySelector('.search-btn');
            
            phoneInput.addEventListener('input', function() {
                if (this.value.length > 0) {
                    searchBtn.style.opacity = '1';
                    searchBtn.style.transform = 'scale(1)';
                } else {
                    searchBtn.style.opacity = '0.8';
                    searchBtn.style.transform = 'scale(0.98)';
                }
            });

            // Format phone number input
            phoneInput.addEventListener('input', function() {
                let value = this.value.replace(/\D/g, '');
                if (value.length > 10) {
                    value = value.slice(0, 10);
                }
                this.value = value;
            });
        });
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📰 Reporter Dashboard</h2>
        <p>Search for patients and manage their blood reports</p>
    </div>

    <div class="welcome-card">
        <h3>👋 Welcome, Reporter!</h3>
        <p>Enter a patient's phone number below to search for their records and add new blood reports. Make sure to enter the complete 10-digit phone number for accurate results.</p>
    </div>

    <form method="post" class="search-form" onsubmit="showLoading()">
        <div class="input-group">
            <input type="text" name="phone" placeholder="Enter 10-digit phone number..." required maxlength="10" pattern="[0-9]{10}">
        </div>
        <button type="submit" class="search-btn">🔍 Search Patient</button>
    </form>

    <div id="loading" class="loading">
        <div class="spinner"></div>
        <p>Searching for patient...</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="error-message">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="features-grid">
        <div class="feature-card">
            <span class="icon">🩸</span>
            <h4>Blood Report Management</h4>
            <p>Add, update, and manage comprehensive blood test reports for patients with detailed parameter tracking.</p>
        </div>
        <div class="feature-card">
            <span class="icon">📊</span>
            <h4>Patient History</h4>
            <p>View complete medical history and track patient progress over time with detailed report analytics.</p>
        </div>
        <div class="feature-card">
            <span class="icon">📱</span>
            <h4>QR Code Access</h4>
            <p>Quick access to patient records through QR codes for efficient report viewing and management.</p>
        </div>
    </div>

    <div class="stats-section">
        <h3>📈 Quick Stats</h3>
        <p>Use the search function above to find patients and add new blood reports. All data is securely stored and easily accessible.</p>
    </div>
</div>
</body>
</html>