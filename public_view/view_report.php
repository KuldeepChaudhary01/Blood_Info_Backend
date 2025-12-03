<?php
session_start();
require_once '../includes/db.php';

if (!isset($_GET['person_id'])) {
    die("❌ Missing person ID.");
}

$person_id = intval($_GET['person_id']);

// Fetch person details
$stmt = $conn->prepare("SELECT * FROM person_details WHERE id = ?");
$stmt->execute([$person_id]);
$person = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$person) {
    die("❌ Person not found.");
}

// Fetch available report types
$stmt = $conn->prepare("SELECT report_type FROM report_details WHERE person_id = ?");
$stmt->execute([$person_id]);
$existingTypes = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html>
<head>
    <title>📄 Report Overview</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #2c3e50;
            position: relative;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 25% 25%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(255,255,255,0.05) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: rgba(255,255,255,0.95);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 
                0 30px 60px rgba(0,0,0,0.12),
                0 10px 30px rgba(0,0,0,0.08);
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h2 {
            color: #4b5563;
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .person-info {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 40px;
            border: 1px solid rgba(102, 126, 234, 0.1);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .person-info h3 {
            color: #1f2937;
            font-size: 1.5em;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .info-item {
            background: rgba(255,255,255,0.8);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(102, 126, 234, 0.1);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .info-item:hover {
            transform: translateY(-5px);
        }

        .info-item strong {
            color: #667eea;
            font-size: 1.1em;
            display: block;
            margin-bottom: 8px;
        }

        .info-item span {
            color: #4b5563;
            font-size: 1.1em;
            font-weight: 500;
        }

        .reports-section {
            margin-bottom: 40px;
        }

        .reports-section h3 {
            color: #1f2937;
            font-size: 1.8em;
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .reports-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .report-card {
            background: rgba(255,255,255,0.9);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(102, 126, 234, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .report-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
        }

        .report-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .report-card.available {
            border-color: rgba(16, 185, 129, 0.3);
        }

        .report-card.available::before {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .report-card.unavailable {
            border-color: rgba(220, 38, 38, 0.3);
            opacity: 0.7;
        }

        .report-card.unavailable::before {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
        }

        .report-icon {
            font-size: 3em;
            margin-bottom: 15px;
            display: block;
        }

        .report-card.available .report-icon {
            color: #10b981;
        }

        .report-card.unavailable .report-icon {
            color: #dc2626;
        }

        .report-title {
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1f2937;
        }

        .report-status {
            font-size: 1em;
            margin-bottom: 20px;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        .report-card.available .report-status {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
        }

        .report-card.unavailable .report-status {
            background: rgba(220, 38, 38, 0.1);
            color: #b91c1c;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1em;
            position: relative;
            overflow: hidden;
            margin: 5px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-secondary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 30px;
            text-decoration: none;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 1.1em;
        }

        .btn-back::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-back:hover::before {
            left: 100%;
        }

        .btn-back:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .divider {
            height: 2px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.3), rgba(118, 75, 162, 0.3));
            border: none;
            margin: 40px 0;
            border-radius: 2px;
        }

        .stats-summary {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .stat-item {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 20px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border: 1px solid rgba(102, 126, 234, 0.1);
            transition: transform 0.3s ease;
            min-width: 150px;
        }

        .stat-item:hover {
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-number.available {
            color: #10b981;
        }

        .stat-number.unavailable {
            color: #dc2626;
        }

        .stat-label {
            color: #6b7280;
            font-weight: 600;
            font-size: 0.9em;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state .icon {
            font-size: 4em;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5em;
            margin-bottom: 15px;
            color: #4b5563;
        }

        .empty-state p {
            font-size: 1.1em;
            margin-bottom: 30px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }
            
            .header h2 {
                font-size: 2em;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .reports-grid {
                grid-template-columns: 1fr;
            }

            .stats-summary {
                flex-direction: column;
                gap: 15px;
            }

            .stat-item {
                min-width: auto;
            }
        }

        /* Animation for cards */
        @keyframes cardEntry {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .report-card {
            animation: cardEntry 0.6s ease-out;
        }

        .report-card:nth-child(1) { animation-delay: 0.1s; }
        .report-card:nth-child(2) { animation-delay: 0.2s; }
        .report-card:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📄 Medical Report Overview</h2>
    </div>

    <div class="person-info">
        <h3>👤 Patient Information</h3>
        <div class="info-grid">
            <div class="info-item">
                <strong>👤 Full Name:</strong>
                <span><?php echo htmlspecialchars($person['name']); ?></span>
            </div>
            <div class="info-item">
                <strong>🎂 Age:</strong>
                <span><?php echo htmlspecialchars($person['age']); ?> years</span>
            </div>
            <div class="info-item">
                <strong>📞 Phone Number:</strong>
                <span><?php echo htmlspecialchars($person['ph_no']); ?></span>
            </div>
            <div class="info-item">
                <strong>🆔 Patient ID:</strong>
                <span>#<?php echo htmlspecialchars($person['id']); ?></span>
            </div>
        </div>
    </div>

    <hr class="divider">

    <?php
    $types = ['CBC', 'BMP', 'CMP'];
    $availableCount = 0;
    $totalCount = count($types);

    foreach ($types as $type) {
        if (in_array($type, $existingTypes)) {
            $availableCount++;
        }
    }
    ?>

    <div class="stats-summary">
        <div class="stat-item">
            <div class="stat-number available"><?php echo $availableCount; ?></div>
            <div class="stat-label">Available Reports</div>
        </div>
        <div class="stat-item">
            <div class="stat-number unavailable"><?php echo $totalCount - $availableCount; ?></div>
            <div class="stat-label">Pending Reports</div>
        </div>
        <div class="stat-item">
            <div class="stat-number" style="color: #667eea;"><?php echo $totalCount; ?></div>
            <div class="stat-label">Total Report Types</div>
        </div>
    </div>

    <div class="reports-section">
        <h3>🧾 Available Medical Reports</h3>
        
        <div class="reports-grid">
            <?php
            $reportIcons = [
                'CBC' => '🩸',
                'BMP' => '⚗️',
                'CMP' => '🧪'
            ];

            $reportNames = [
                'CBC' => 'Complete Blood Count',
                'BMP' => 'Basic Metabolic Panel',
                'CMP' => 'Comprehensive Metabolic Panel'
            ];

            foreach ($types as $type):
                $lower = strtolower($type);
                $isAvailable = in_array($type, $existingTypes);
                $cardClass = $isAvailable ? 'available' : 'unavailable';
                $icon = $reportIcons[$type];
                $fullName = $reportNames[$type];
            ?>
                <div class="report-card <?php echo $cardClass; ?>">
                    <div class="report-icon"><?php echo $icon; ?></div>
                    <div class="report-title"><?php echo $type; ?></div>
                    <div class="report-subtitle" style="color: #6b7280; font-size: 0.9em; margin-bottom: 15px;">
                        <?php echo $fullName; ?>
                    </div>
                    
                    <?php if ($isAvailable): ?>
                        <div class="report-status">✅ Available</div>
                        <div style="margin-top: 15px;">
                            <a href="view_<?php echo $lower; ?>.php?person_id=<?php echo $person_id; ?>" class="btn btn-primary">
                                👁️ View Report
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="report-status">⏳ Not Available</div>
                        <div style="margin-top: 15px;">
                            <button class="btn btn-secondary" disabled>
                                📋 Report Pending
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    $dashboard = "";
    switch ($_SESSION['role']) {
        case 'ADMIN':
            $dashboard = "admin/dashboard.php";
            break;
        case 'REPORTER':
            $dashboard = "reporter/dashboard.php";
            break;
        case 'QR_GENERATOR':
            $dashboard = "qr/dashboard.php";
            break;
        default:
            $dashboard = "login.php";
    }
    ?>
    <a href="../<?php echo $dashboard; ?>" class="btn-back">← Back to Dashboard</a>
</div>
</body>
</html>