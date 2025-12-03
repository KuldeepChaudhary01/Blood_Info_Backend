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
        'Albumin' => $_POST['albumin'],
        'ALP' => $_POST['alp'],
        'ALT' => $_POST['alt'],
        'AST' => $_POST['ast'],
        'Total Bilirubin' => $_POST['bilirubin'],
        'Total Protein' => $_POST['protein'],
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
    $reportType = 'CMP';
    $createdBy = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO report_details (person_id, report_type, report_data, created_by) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$person_id, $reportType, $jsonReport, $createdBy])) {
        header("Location: report_options.php?person_id=" . $person_id);
        exit();
    } else {
        $message = "❌ Failed to save CMP report.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add CMP Report</title>
    <link rel="stylesheet" href="../assets/css/add_report.css">
    
    <script>
        function validateForm() {
            const form = document.getElementById('cmpForm');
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
        <h2>🧪 Add CMP Report</h2>
        <p>Comprehensive Metabolic Panel - Complete Laboratory Analysis</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : 'success'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="report-info">
        <h3>📊 CMP Test Information</h3>
        <p>Comprehensive Metabolic Panel (CMP) provides important information about your body's chemical balance and metabolism, including liver function, kidney function, blood sugar, and protein levels.</p>
    </div>

    <form method="post" id="cmpForm" class="form-container">
        <!-- Liver Function Tests -->
        <div class="form-section">
            <h3 class="section-title">🫀 Liver Function Tests</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="albumin">🟡 Albumin:</label>
                    <input type="text" id="albumin" name="albumin" placeholder="Enter albumin level..." required>
                    <div class="reference-range">Normal range: 3.5-5.0 g/dL</div>
                </div>

                <div class="form-group">
                    <label for="alp">🔬 ALP (Alkaline Phosphatase):</label>
                    <input type="text" id="alp" name="alp" placeholder="Enter ALP level..." required>
                    <div class="reference-range">Normal range: 44-147 U/L</div>
                </div>

                <div class="form-group">
                    <label for="alt">🧪 ALT (Alanine Aminotransferase):</label>
                    <input type="text" id="alt" name="alt" placeholder="Enter ALT level..." required>
                    <div class="reference-range">Normal range: 7-56 U/L</div>
                </div>

                <div class="form-group">
                    <label for="ast">⚗️ AST (Aspartate Aminotransferase):</label>
                    <input type="text" id="ast" name="ast" placeholder="Enter AST level..." required>
                    <div class="reference-range">Normal range: 10-40 U/L</div>
                </div>

                <div class="form-group">
                    <label for="bilirubin">🟨 Total Bilirubin:</label>
                    <input type="text" id="bilirubin" name="bilirubin" placeholder="Enter bilirubin level..." required>
                    <div class="reference-range">Normal range: 0.3-1.2 mg/dL</div>
                </div>

                <div class="form-group">
                    <label for="protein">🥩 Total Protein:</label>
                    <input type="text" id="protein" name="protein" placeholder="Enter protein level..." required>
                    <div class="reference-range">Normal range: 6.3-8.2 g/dL</div>
                </div>
            </div>
        </div>

        <!-- Electrolytes -->
        <div class="form-section">
            <h3 class="section-title">⚡ Electrolytes</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="sodium">🧂 Sodium:</label>
                    <input type="text" id="sodium" name="sodium" placeholder="Enter sodium level..." required>
                    <div class="reference-range">Normal range: 136-145 mEq/L</div>
                </div>

                <div class="form-group">
                    <label for="potassium">🍌 Potassium:</label>
                    <input type="text" id="potassium" name="potassium" placeholder="Enter potassium level..." required>
                    <div class="reference-range">Normal range: 3.5-5.0 mEq/L</div>
                </div>

                <div class="form-group">
                    <label for="chloride">💧 Chloride:</label>
                    <input type="text" id="chloride" name="chloride" placeholder="Enter chloride level..." required>
                    <div class="reference-range">Normal range: 98-107 mEq/L</div>
                </div>

                <div class="form-group">
                    <label for="co2">💨 CO2:</label>
                    <input type="text" id="co2" name="co2" placeholder="Enter CO2 level..." required>
                    <div class="reference-range">Normal range: 22-29 mEq/L</div>
                </div>
            </div>
        </div>

        <!-- Metabolic & Kidney Function -->
        <div class="form-section">
            <h3 class="section-title">🔬 Metabolic & Kidney Function</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label for="glucose">🍯 Glucose:</label>
                    <input type="text" id="glucose" name="glucose" placeholder="Enter glucose level..." required>
                    <div class="reference-range">Normal range: 70-100 mg/dL (fasting)</div>
                </div>

                <div class="form-group">
                    <label for="bun">🔍 BUN (Blood Urea Nitrogen):</label>
                    <input type="text" id="bun" name="bun" placeholder="Enter BUN level..." required>
                    <div class="reference-range">Normal range: 7-20 mg/dL</div>
                </div>

                <div class="form-group">
                    <label for="creatinine">🧬 Creatinine:</label>
                    <input type="text" id="creatinine" name="creatinine" placeholder="Enter creatinine level..." required>
                    <div class="reference-range">Normal range: 0.6-1.2 mg/dL</div>
                </div>

                <div class="form-group">
                    <label for="calcium">🦴 Calcium:</label>
                    <input type="text" id="calcium" name="calcium" placeholder="Enter calcium level..." required>
                    <div class="reference-range">Normal range: 8.5-10.5 mg/dL</div>
                </div>
            </div>
        </div>

        <div class="submit-section">
            <button type="submit" id="submitBtn" class="submit-btn">
                📝 Submit CMP Report
            </button>
        </div>
    </form>

    <a href="report_options.php?person_id=<?php echo $person_id; ?>" class="back-link">
        ← Back to Report Options
    </a>
</div>
</body>
</html>