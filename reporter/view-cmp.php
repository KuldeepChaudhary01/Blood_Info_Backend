<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['person_id'])) {
    header("Location: dashboard.php");
    exit();
}

$person_id = intval($_GET['person_id']);

$stmt = $conn->prepare("SELECT * FROM person_details WHERE id = ?");
$stmt->execute([$person_id]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$person) {
    die("❌ Person not found!");
}

$stmt = $conn->prepare("SELECT report_data FROM report_details WHERE person_id = ? AND report_type = 'CMP'");
$stmt->execute([$person_id]);
$reportRow = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reportRow) {
    die("❌ CMP Report not found!");
}

$reportData = json_decode($reportRow['report_data'], true);

$normalRanges = [
    'Glucose' => '70-100 mg/dL',
    'BUN' => '7-20 mg/dL',
    'Creatinine' => '0.7-1.3 mg/dL',
    'Sodium' => '136-145 mEq/L',
    'Potassium' => '3.5-5.2 mEq/L',
    'Chloride' => '98-107 mEq/L',
    'CO2' => '22-28 mEq/L',
    'Anion Gap' => '8-16 mEq/L',
    'Total Protein' => '6.0-8.3 g/dL',
    'Albumin' => '3.5-5.0 g/dL',
    'Total Bilirubin' => '0.3-1.2 mg/dL',
    'Direct Bilirubin' => '0.0-0.4 mg/dL',
    'ALT' => '7-56 U/L',
    'AST' => '10-40 U/L',
    'ALP' => '44-147 U/L',
    'Calcium' => '8.7-10.2 mg/dL'
];

function getValueStatus($key, $value, $normalRanges) {
    if (!isset($normalRanges[$key])) return 'unknown';
    preg_match('/([\d\.]+)-([\d\.]+)/', $normalRanges[$key], $matches);
    if (count($matches) !== 3) return 'unknown';

    $low = (float)$matches[1];
    $high = (float)$matches[2];

    if ($value < $low) {
        return 'low';
    } elseif ($value > $high) {
        return 'high';
    } else {
        return 'normal';
    }
}


function getParameterIcon($key) {
    $icons = [
        'Glucose' => '🍯',
        'BUN' => '🧪',
        'Creatinine' => '🔬',
        'Sodium' => '🧂',
        'Potassium' => '🥔',
        'Chloride' => '⚗️',
        'CO2' => '💨',
        'Anion Gap' => '⚡',
        'Total Protein' => '🥩',
        'Albumin' => '🥛',
        'Total Bilirubin' => '🟡',
        'Direct Bilirubin' => '🟨',
        'ALT' => '🔬',
        'AST' => '🧬',
        'Calcium' => '🦴',
        'ALP' => '💊'
    ];
    return isset($icons[$key]) ? $icons[$key] : '📋';
}

function getParameterCategory($key) {
    $categories = [
        'Glucose' => 'Metabolic',
        'BUN' => 'Kidney Function',
        'Creatinine' => 'Kidney Function',
        'Sodium' => 'Electrolytes',
        'Potassium' => 'Electrolytes',
        'Chloride' => 'Electrolytes',
        'CO2' => 'Electrolytes',
        'Anion Gap' => 'Electrolytes',
        'Total Protein' => 'Liver Function',
        'Albumin' => 'Liver Function',
        'Total Bilirubin' => 'Liver Function',
        'Direct Bilirubin' => 'Liver Function',
        'ALT' => 'Liver Function',
        'AST' => 'Liver Function',
        'Calcium' => 'Minerals',
        'ALP' => 'Liver Function'
    ];
    return isset($categories[$key]) ? $categories[$key] : 'General';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🧪 CMP Report - <?php echo htmlspecialchars($person['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/view_report.css">
    <script>
        function printReport() {
            window.print();
        }
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🧪 Comprehensive Metabolic Panel (CMP) Report</h2>
        <div class="subtitle">Complete Chemical Analysis of Blood & Liver Function</div>
    </div>

    <div class="patient-info">
        <h3>👤 Patient Information</h3>
        <div class="patient-details">
            <div class="patient-detail">
                <strong>Name:</strong>
                <span><?php echo htmlspecialchars($person['name']); ?></span>
            </div>
            <div class="patient-detail">
                <strong>Age:</strong>
                <span><?php echo htmlspecialchars($person['age']); ?> years</span>
            </div>
            <div class="patient-detail">
                <strong>Phone:</strong>
                <span><?php echo htmlspecialchars($person['ph_no']); ?></span>
            </div>
            <div class="patient-detail">
                <strong>Patient ID:</strong>
                <span>#<?php echo htmlspecialchars($person['id']); ?></span>
            </div>
        </div>
    </div>

    <div class="report-info">
        <h3>📊 Report Details</h3>
        <p>Comprehensive metabolic panel analyzing glucose, electrolytes, kidney function, and liver enzymes</p>
    </div>

    <div class="categories-overview">
        <div class="category-card">
            <h4>🍯 Metabolic</h4>
            <p>Glucose levels</p>
        </div>
        <div class="category-card">
            <h4>🫘 Kidney Function</h4>
            <p>BUN, Creatinine</p>
        </div>
        <div class="category-card">
            <h4>⚡ Electrolytes</h4>
            <p>Sodium, Potassium, Chloride, CO2</p>
        </div>
        <div class="category-card">
            <h4>🫀 Liver Function</h4>
            <p>ALT, AST, ALP, Bilirubin, Protein</p>
        </div>
    </div>

    <button class="print-button" onclick="printReport()">
        🖨️ Print Report
    </button>

    <div class="legend">
        <h4>📋 Status Legend</h4>
        <div class="legend-items">
            <div class="legend-item">
                <span class="status-badge status-normal">Normal</span>
                <span>Within reference range</span>
            </div>
            <div class="legend-item">
                <span class="status-badge status-high">High</span>
                <span>Above reference range</span>
            </div>
            <div class="legend-item">
                <span class="status-badge status-low">Low</span>
                <span>Below reference range</span>
            </div>
        </div>
    </div>

    <div class="report-table-container">
        <table class="report-table">
            <thead>
                <tr>
                    <th>🔬 Parameter</th>
                    <th>📊 Value</th>
                    <th>📏 Reference Range</th>
                    <th>🏷️ Category</th>
                    <th>🎯 Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reportData as $key => $value): ?>
                    <tr>
                        <td>
                            <div class="parameter-name">
                                <?php echo getParameterIcon($key); ?>
                                <span><?php echo htmlspecialchars($key); ?></span>
                            </div>
                        </td>
                        <td>
                            <div class="parameter-value">
                                <?php echo htmlspecialchars($value); ?>
                            </div>
                        </td>
                        <td>
                            <div class="normal-range">
                                <?php echo isset($normalRanges[$key]) ? $normalRanges[$key] : 'N/A'; ?>
                            </div>
                        </td>
                        <td>
                            <?php 
                            $category = getParameterCategory($key);
                            $categoryClass = 'category-' . strtolower(str_replace(' ', '-', str_replace(' Function', '', $category)));
                            ?>
                            <div class="category-badge <?php echo $categoryClass; ?>">
                                <?php echo $category; ?>
                            </div>
                        </td>
                        <td>
                            <?php 
                            $status = getValueStatus($key, $value, $normalRanges);
                            $statusClass = 'status-' . $status;
                            $statusText = ucfirst($status);
                            $statusIcon = $status === 'normal' ? '✅' : ($status === 'high' ? '⬆️' : '⬇️');
                            ?>
                            <div class="status-badge <?php echo $statusClass; ?>">
                                <?php echo $statusIcon . ' ' . $statusText; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="timestamp">
        <p>📅 Report generated on: <?php echo date('F j, Y \a\t g:i A'); ?></p>
        <p>🏥 Medical Laboratory System</p>
    </div>

    <a href="report_options.php?person_id=<?php echo $person_id; ?>" class="btn-back">
        ← Back to Report Options
    </a>
</div>
</body>
</html>