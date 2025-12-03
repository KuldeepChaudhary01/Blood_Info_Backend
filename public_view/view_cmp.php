<?php
session_start();
require_once '../includes/db.php';



if (!isset($_GET['person_id'])) {
    die("❌ Missing person ID.");
}

$person_id = intval($_GET['person_id']);

// Fetch person details for header
$stmt = $conn->prepare("SELECT * FROM person_details WHERE id = ?");
$stmt->execute([$person_id]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch CMP report data
$stmt = $conn->prepare("SELECT report_data FROM report_details WHERE person_id = ? AND report_type = 'CMP'");
$stmt->execute([$person_id]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("❌ CMP report not found.");
}

$data = json_decode($report['report_data'], true);

// Define normal ranges for CMP parameters
$normalRanges = [
    'Glucose' => '70-100 mg/dL',
    'BUN' => '7-20 mg/dL',
    'Creatinine' => '0.7-1.3 mg/dL',
    'BUN/Creatinine Ratio' => '10-20',
    'Sodium' => '136-145 mEq/L',
    'Potassium' => '3.5-5.2 mEq/L',
    'Chloride' => '98-107 mEq/L',
    'CO2' => '22-28 mEq/L',
    'Anion Gap' => '8-16 mEq/L',
    'Protein Total' => '6.0-8.3 g/dL',
    'Albumin' => '3.5-5.0 g/dL',
    'Globulin' => '2.3-3.4 g/dL',
    'A/G Ratio' => '1.1-2.5',
    'Bilirubin Total' => '0.3-1.2 mg/dL',
    'Alkaline Phosphatase' => '44-147 IU/L',
    'AST' => '10-40 IU/L',
    'ALT' => '7-56 IU/L',
    'Calcium' => '8.7-10.2 mg/dL',
    'Total Protein' => '6.0-8.3 g/dL',
    'Total Bilirubin' => '0.3-1.2 mg/dL',
    'ALP' => '44-147 U/L'
];

// Function to determine if value is normal, high, or low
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

// Function to get appropriate icon for each parameter
function getParameterIcon($key) {
    $icons = [
        'Glucose' => '🍯',
        'BUN' => '🧪',
        'Creatinine' => '🔬',
        'BUN/Creatinine Ratio' => '📊',
        'Sodium' => '🧂',
        'Potassium' => '🥔',
        'Chloride' => '⚗️',
        'CO2' => '💨',
        'Anion Gap' => '⚡',
        'Protein Total' => '🥩',
        'Albumin' => '🥛',
        'Globulin' => '🔵',
        'A/G Ratio' => '⚖️',
        'Bilirubin Total' => '🟡',
        'Alkaline Phosphatase' => '🧬',
        'AST' => '🫀',
        'ALT' => '🫀',
        'Calcium' => '🦴',
        'Total Bilirubin' => '🟡',
        'ALP' => '💊'
        
    ];
    return isset($icons[$key]) ? $icons[$key] : '📋';
}

// Function to get parameter category
function getParameterCategory($key) {
    $categories = [
        'Glucose' => 'Metabolic',
        'BUN' => 'Kidney Function',
        'Creatinine' => 'Kidney Function',
        'BUN/Creatinine Ratio' => 'Kidney Function',
        'Sodium' => 'Electrolytes',
        'Potassium' => 'Electrolytes',
        'Chloride' => 'Electrolytes',
        'CO2' => 'Electrolytes',
        'Anion Gap' => 'Electrolytes',
        'Protein Total' => 'Protein',
        'Albumin' => 'Protein',
        'Globulin' => 'Protein',
        'A/G Ratio' => 'Protein',
        'Bilirubin Total' => 'Liver Function',
        'Alkaline Phosphatase' => 'Liver Function',
        'AST' => 'Liver Function',
        'ALT' => 'Liver Function',
        'Total Protein' => 'Liver Function',
        'Total Bilirubin' => 'Liver Function',
        'Calcium' => 'Minerals',
        'ALP' => 'Liver Function'
        
    ];
    return isset($categories[$key]) ? $categories[$key] : 'General';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🧪 CMP Report</title>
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
        <div class="subtitle">Complete Chemical Analysis of Blood</div>
    </div>

    <?php if ($person): ?>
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
    <?php endif; ?>

    <div class="report-info">
        <h3>📊 Report Details</h3>
        <p>Comprehensive metabolic panel analyzing glucose, electrolytes, kidney function, liver function, and protein levels</p>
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
            <p>Sodium, Potassium, Chloride</p>
        </div>
        <div class="category-card">
            <h4>🥩 Proteins</h4>
            <p>Total Protein, Albumin</p>
        </div>
        <div class="category-card">
            <h4>🫀 Liver Function</h4>
            <p>ALT, AST, Bilirubin</p>
        </div>
        <div class="category-card">
            <h4>🦴 Minerals</h4>
            <p>Calcium levels</p>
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
                <?php foreach ($data as $key => $value): ?>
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

    <a href="view_report.php?person_id=<?php echo $person_id; ?>" class="btn-back">
        ← Back to Report Overview
    </a>
</div>
</body>
</html>