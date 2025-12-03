<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'REPORTER') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['person_id'])) {
    header("Location: dashboard.php");
    exit();
}

$person_id = intval($_GET['person_id']);
$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $reportData = [
        'Sodium' => $_POST['sodium'],
        'Potassium' => $_POST['potassium'],
        'Chloride' => $_POST['chloride'],
        'CO2' => $_POST['co2'],
        'Glucose' => $_POST['glucose'],
        'BUN' => $_POST['bun'],
        'Creatinine' => $_POST['creatinine'],
        'Calcium' => $_POST['calcium']
    ];

    $jsonReport = json_encode($reportData);
    $reportType = 'BMP';
    $createdBy = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO report_details (person_id, report_type, report_data, created_by) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$person_id, $reportType, $jsonReport, $createdBy])) {
        header("Location: report_options.php?person_id=" . $person_id);
        exit();
    } else {
        $message = "❌ Failed to save BMP report.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add BMP Report</title>
    <link rel="stylesheet" href="../assets/css/add_report.css">
    <script>
        function validateForm() {
            const form = document.getElementById('bmpForm');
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
        <h2>🧪 Add BMP Report</h2>
        <p>Basic Metabolic Panel - Essential Chemistry Analysis</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : 'success'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="report-info">
        <h3>📊 BMP Test Information</h3>
        <p>Basic Metabolic Panel (BMP) measures glucose, electrolytes, and kidney function markers to assess your body's chemical balance and metabolism.</p>
    </div>

    <form method="post" id="bmpForm" class="form-container">
        <div class="form-sections">
            <div class="form-section">
                <h3 class="section-title">
                    ⚡ Electrolytes
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="sodium">🧂 Sodium <span class="unit">(mEq/L)</span>:</label>
                        <input type="text" id="sodium" name="sodium" placeholder="Enter sodium level..." required>
                        <div class="reference-range">Normal range: 136-145 mEq/L</div>
                    </div>

                    <div class="form-group">
                        <label for="potassium">🍌 Potassium <span class="unit">(mEq/L)</span>:</label>
                        <input type="text" id="potassium" name="potassium" placeholder="Enter potassium level..." required>
                        <div class="reference-range">Normal range: 3.5-5.1 mEq/L</div>
                    </div>

                    <div class="form-group">
                        <label for="chloride">⚪ Chloride <span class="unit">(mEq/L)</span>:</label>
                        <input type="text" id="chloride" name="chloride" placeholder="Enter chloride level..." required>
                        <div class="reference-range">Normal range: 98-107 mEq/L</div>
                    </div>

                    <div class="form-group">
                        <label for="co2">💨 CO2 <span class="unit">(mEq/L)</span>:</label>
                        <input type="text" id="co2" name="co2" placeholder="Enter CO2 level..." required>
                        <div class="reference-range">Normal range: 22-29 mEq/L</div>
                    </div>
                </div>
            </div>


            <div class="form-section">
                <h3 class="section-title">
                    🔬 Metabolic & Kidney Function
                </h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="glucose">🍯 Glucose <span class="unit">(mg/dL)</span>:</label>
                        <input type="text" id="glucose" name="glucose" placeholder="Enter glucose level..." required>
                        <div class="reference-range">Normal range: 70-100 mg/dL (fasting)</div>
                    </div>

                    <div class="form-group">
                        <label for="bun">🫘 BUN <span class="unit">(mg/dL)</span>:</label>
                        <input type="text" id="bun" name="bun" placeholder="Enter BUN level..." required>
                        <div class="reference-range">Normal range: 7-20 mg/dL</div>
                    </div>

                    <div class="form-group">
                        <label for="creatinine">🧬 Creatinine <span class="unit">(mg/dL)</span>:</label>
                        <input type="text" id="creatinine" name="creatinine" placeholder="Enter creatinine level..." required>
                        <div class="reference-range">Normal range: 0.6-1.2 mg/dL</div>
                    </div>

                    <div class="form-group">
                        <label for="calcium">🦴 Calcium <span class="unit">(mg/dL)</span>:</label>
                        <input type="text" id="calcium" name="calcium" placeholder="Enter calcium level..." required>
                        <div class="reference-range">Normal range: 8.5-10.5 mg/dL</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="submit-section">
            <button type="submit" id="submitBtn" class="submit-btn">
                📝 Submit BMP Report
            </button>
        </div>
    </form>

    <a href="report_options.php?person_id=<?php echo $person_id; ?>" class="back-link">
        ← Back to Report Options
    </a>
</div>
</body>
</html>