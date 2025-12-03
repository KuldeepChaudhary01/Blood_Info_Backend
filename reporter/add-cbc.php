<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'REPORTER') {
    header("Location: ../login.php");
    exit();
}

$person_id = $_GET['person_id'] ?? null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wbc = $_POST['wbc'];
    $rbc = $_POST['rbc'];
    $hgb = $_POST['hgb'];
    $hct = $_POST['hct'];

    $reportData = [
        'wbc' => $wbc,
        'rbc' => $rbc,
        'hgb' => $hgb,
        'hct' => $hct
    ];

    $stmt = $conn->prepare("INSERT INTO report_details (person_id, report_type, report_data, created_by) VALUES (?, 'CBC', ?, ?)");
    $result = $stmt->execute([
        $person_id,
        json_encode($reportData),
        $_SESSION['user_id']
    ]);

    if ($result) {
        header("Location: report_options.php?person_id=" . $person_id);
        exit();
    } else {
        $message = "❌ Failed to add CBC Report.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add CBC Report</title>
    <link rel="stylesheet" href="../assets/css/add_report.css">
    <script>
        function validateForm() {
            const form = document.getElementById('cbcForm');
            const submitBtn = document.getElementById('submitBtn');
            
            form.addEventListener('submit', function(e) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '🔄 Submitting Report...';
            });
        }

        function addInputValidation() {
            const inputs = document.querySelectorAll('input[type="text"], input[type="number"]');
            
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim() === '') {
                        this.style.borderColor = 'rgba(220, 38, 38, 0.3)';
                    } else {
                        this.style.borderColor = 'rgba(16, 185, 129, 0.3)';
                    }
                });
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            validateForm();
            addInputValidation();
        });
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🧪 Add CBC Report</h2>
        <p>Complete Blood Count - Laboratory Analysis</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : 'success'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="report-info">
        <h3>📋 CBC Test Information</h3>
        <p>Complete Blood Count (CBC) is a blood test that evaluates your overall health and detects various disorders such as anemia, infection, and leukemia.</p>
    </div>

    <form method="post" id="cbcForm" class="form-container">
        <div class="form-grid">
            <div class="form-group">
                <label for="wbc">🔴 WBC Count (White Blood Cells):</label>
                <input type="text" id="wbc" name="wbc" placeholder="Enter WBC count..." required>
                <div class="reference-range">Normal range: 4,000-11,000 cells/µL</div>
            </div>

            <div class="form-group">
                <label for="rbc">🩸 RBC Count (Red Blood Cells):</label>
                <input type="text" id="rbc" name="rbc" placeholder="Enter RBC count..." required>
                <div class="reference-range">Normal range: 4.5-5.5 million cells/µL</div>
            </div>

            <div class="form-group">
                <label for="hgb">🫀 Hemoglobin (HGB):</label>
                <input type="text" id="hgb" name="hgb" placeholder="Enter hemoglobin level..." required>
                <div class="reference-range">Normal range: 12-16 g/dL</div>
            </div>

            <div class="form-group">
                <label for="hct">📊 Hematocrit (HCT):</label>
                <input type="text" id="hct" name="hct" placeholder="Enter hematocrit percentage..." required>
                <div class="reference-range">Normal range: 36-46%</div>
            </div>
        </div>

        <div class="submit-section">
            <button type="submit" id="submitBtn" class="submit-btn">
                📝 Submit CBC Report
            </button>
        </div>
    </form>

    <a href="report_options.php?person_id=<?php echo $person_id; ?>" class="back-link">
        ← Back to Report Options
    </a>
</div>
</body>
</html>