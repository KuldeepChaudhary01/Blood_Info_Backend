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


$stmt = $conn->prepare("SELECT * FROM person_details WHERE id = ?");
$stmt->execute([$person_id]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);


$stmt = $conn->prepare("SELECT report_data FROM report_details WHERE person_id = ? AND report_type = 'CBC'");
$stmt->execute([$person_id]);
$report = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    die("❌ CBC report not found!");
}

$reportData = json_decode($report['report_data'], true);

// Only include these 4 keys (use lowercase keys as stored in DB)
$data = [
    'WBC' => $reportData['wbc'] ?? null,
    'RBC' => $reportData['rbc'] ?? null,
    'Hemoglobin' => $reportData['hgb'] ?? null,
    'Hematocrit' => $reportData['hct'] ?? null
];

// Normal ranges for CBC
$normalRanges = [
    'WBC' => '4.0-11.0 × 10³/μL',
    'RBC' => '4.5-5.5 × 10⁶/μL',
    'Hemoglobin' => '12.0-16.0 g/dL',
    'Hematocrit' => '36-46%'
];


// Determine value status
function getValueStatus($key, $value, $normalRanges) {
    if (!isset($normalRanges[$key])) return 'unknown';
    preg_match('/([\d\.]+)-([\d\.]+)/', $normalRanges[$key], $matches);
    if (count($matches) !== 3) return 'unknown';

    $low = (float)$matches[1];
    $high = (float)$matches[2];

    if ($value < $low) return 'low';
    if ($value > $high) return 'high';
    return 'normal';
}

// Icons
function getParameterIcon($key) {
    $icons = [
        'WBC' => '🦠',
        'RBC' => '🔴',
        'Hemoglobin' => '💉',
        'Hematocrit' => '📊'
    ];
    return $icons[$key] ?? '📋';
}

function getParameterCategory($key) {
    $categories = [
        'WBC' => 'White Blood Cells',
        'RBC' => 'Red Blood Cells',
        'Hemoglobin' => 'Red Blood Cells',
        'Hematocrit' => 'Red Blood Cells'
    ];
    return $categories[$key] ?? 'General';
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>🧪 CBC Report</title>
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
        <h2>🩸 Complete Blood Count (CBC) Report</h2>
        <div class="subtitle">Comprehensive Blood Analysis</div>
    </div>

    <?php if ($person): ?>
    <div class="patient-info">
        <h3>👤 Patient Information</h3>
        <div class="patient-details">
            <div class="patient-detail"><strong>Name:</strong> <span><?= htmlspecialchars($person['name']) ?></span></div>
            <div class="patient-detail"><strong>Age:</strong> <span><?= htmlspecialchars($person['age']) ?> years</span></div>
            <div class="patient-detail"><strong>Phone:</strong> <span><?= htmlspecialchars($person['ph_no']) ?></span></div>
            <div class="patient-detail"><strong>Patient ID:</strong> <span>#<?= htmlspecialchars($person['id']) ?></span></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="report-info">
        <h3>📊 Report Details</h3>
        <p>Analysis of red and white blood cells, hemoglobin levels, and platelets</p>
    </div>

    <div class="categories-overview">
        <div class="category-card"><h4>🦠 White Blood Cells</h4><p>WBC, Neutrophils, Lymphocytes, etc.</p></div>
        <div class="category-card"><h4>🔴 Red Blood Cells</h4><p>RBC, Hemoglobin, MCV, etc.</p></div>
        <div class="category-card"><h4>🩸 Platelets</h4><p>Platelet count</p></div>
    </div>

    <button class="print-button" onclick="printReport()">🖨️ Print Report</button>

    <div class="legend">
        <h4>📋 Status Legend</h4>
        <div class="legend-items">
            <div class="legend-item"><span class="status-badge status-normal">Normal</span><span>Within reference range</span></div>
            <div class="legend-item"><span class="status-badge status-high">High</span><span>Above reference range</span></div>
            <div class="legend-item"><span class="status-badge status-low">Low</span><span>Below reference range</span></div>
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
                    <?php 
                        $status = getValueStatus($key, $value, $normalRanges);
                        $statusClass = 'status-' . $status;
                        $statusIcon = $status === 'normal' ? '✅' : ($status === 'high' ? '⬆️' : '⬇️');
                        $category = getParameterCategory($key);
                        $categoryClass = 'category-' . strtolower(str_replace(' ', '-', $category));
                    ?>
                    <tr>
                        <td><div class="parameter-name"><?= getParameterIcon($key) ?> <span><?= htmlspecialchars($key) ?></span></div></td>
                        <td><div class="parameter-value"><?= htmlspecialchars($value) ?></div></td>
                        <td><div class="normal-range"><?= $normalRanges[$key] ?? 'N/A' ?></div></td>
                        <td><div class="category-badge <?= $categoryClass ?>"><?= $category ?></div></td>
                        <td><div class="status-badge <?= $statusClass ?>"><?= $statusIcon . ' ' . ucfirst($status) ?></div></td>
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