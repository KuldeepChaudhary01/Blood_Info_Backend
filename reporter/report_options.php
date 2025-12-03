<?php
session_start();
require_once '../includes/db.php';
include '../includes/navbar.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'REPORTER') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['person_id'])) {
    header("Location: dashboard.php");
    exit();
}

$person_id = intval($_GET['person_id']);

// Fetch person
$stmt = $conn->prepare("SELECT * FROM person_details WHERE id = ?");
$stmt->execute([$person_id]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$person) {
    die("❌ Person not found!");
}

// Fetch existing reports
$stmt = $conn->prepare("SELECT report_type FROM report_details WHERE person_id = ?");
$stmt->execute([$person_id]);
$existingTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);

function hasReport($type, $existingTypes) {
    return in_array($type, $existingTypes);
}

// Count total reports
$totalReports = count($existingTypes);
$totalPossibleReports = 3; // CBC, BMP, CMP
$completionPercentage = ($totalReports / $totalPossibleReports) * 100;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Options - <?php echo htmlspecialchars($person['name']); ?></title>
    <link rel="stylesheet" href="../assets/css/report_option.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📋 Medical Reports Dashboard</h2>
        <p>Manage and view medical reports for the selected person</p>
    </div>

    <div class="person-info">
        <div class="person-details">
            <div class="person-detail">
                <div class="icon">👤</div>
                <div class="label">Patient Name</div>
                <div class="value"><?php echo htmlspecialchars($person['name']); ?></div>
            </div>
            <div class="person-detail">
                <div class="icon">🎂</div>
                <div class="label">Age</div>
                <div class="value"><?php echo htmlspecialchars($person['age']); ?> years</div>
            </div>
            <div class="person-detail">
                <div class="icon">📞</div>
                <div class="label">Phone Number</div>
                <div class="value"><?php echo htmlspecialchars($person['ph_no']); ?></div>
            </div>
            <div class="person-detail">
                <div class="icon">🆔</div>
                <div class="label">Patient ID</div>
                <div class="value">#<?php echo $person['id']; ?></div>
            </div>
        </div>
    </div>

    <div class="progress-section">
        <div class="progress-header">
            <span class="progress-title">📊 Report Completion Progress</span>
            <span class="progress-percentage"><?php echo round($completionPercentage); ?>%</span>
        </div>
        <div class="progress-bar">
            <div class="progress-fill" style="--progress-width: <?php echo $completionPercentage; ?>%; width: <?php echo $completionPercentage; ?>%;"></div>
        </div>
        <div class="progress-stats">
            <span><?php echo $totalReports; ?> of <?php echo $totalPossibleReports; ?> reports completed</span>
            <span>
                <?php if ($completionPercentage >= 100): ?>
                    <span class="completion-badge high">All Complete ✅</span>
                <?php elseif ($completionPercentage >= 66): ?>
                    <span class="completion-badge medium">Nearly Complete 🟡</span>
                <?php else: ?>
                    <span class="completion-badge low">In Progress 🔄</span>
                <?php endif; ?>
            </span>
        </div>
    </div>

    <div class="reports-grid">
        <?php 
        $reports = [
            'CBC' => [
                'icon' => '🩸',
                'title' => 'Complete Blood Count',
                'description' => 'Comprehensive blood analysis including red blood cells, white blood cells, hemoglobin, hematocrit, and platelets.'
            ],
            'BMP' => [
                'icon' => '🧪',
                'title' => 'Basic Metabolic Panel',
                'description' => 'Essential blood chemistry tests including glucose, electrolytes, kidney function markers, and acid-base balance.'
            ],
            'CMP' => [
                'icon' => '⚗️',
                'title' => 'Comprehensive Metabolic Panel',
                'description' => 'Extended metabolic testing including liver function, proteins, and additional chemistry markers for complete health assessment.'
            ]
        ];
        
        foreach ($reports as $type => $info): 
            $hasReportData = hasReport($type, $existingTypes);
        ?>
        <div class="report-card <?php echo $hasReportData ? 'completed' : ''; ?>">
            <div class="report-icon"><?php echo $info['icon']; ?></div>
            <div class="report-title"><?php echo $info['title']; ?> (<?php echo $type; ?>)</div>
            <div class="report-description"><?php echo $info['description']; ?></div>
            
            <div class="report-status <?php echo $hasReportData ? 'completed' : 'pending'; ?>">
                <?php if ($hasReportData): ?>
                    <span>✅ Report Available</span>
                <?php else: ?>
                    <span>⏳ Report Pending</span>
                <?php endif; ?>
            </div>
            
            <div class="report-action">
                <?php if ($hasReportData): ?>
                    <a href="view-<?php echo strtolower($type); ?>.php?person_id=<?php echo $person_id; ?>" class="btn btn-success">
                        👁️ View <?php echo $type; ?> Report
                    </a>
                <?php else: ?>
                    <a href="add-<?php echo strtolower($type); ?>.php?person_id=<?php echo $person_id; ?>" class="btn btn-primary">
                        ➕ Add <?php echo $type; ?> Report
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>
</body>
</html>