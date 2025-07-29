<?php
session_start();
include '../includes/navbar.php';
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'QR_GENERATOR') {
    header("Location: ../login.php");
    exit();
}

$person = null;
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['phone'])) {
    $phone = trim($_POST['phone']);

    $stmt = $conn->prepare("SELECT * FROM person_details WHERE ph_no = ?");
    $stmt->execute([$phone]);

    if ($stmt->rowCount() > 0) {
        $person = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "❌ No person found with that phone number.";
    }
}

// Handle deletion with QR file deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $deleteId = intval($_POST['delete_id']);

    try {
        // Start transaction for data consistency
        $conn->beginTransaction();
        
        // First, get the QR code key before deleting the person
        $stmt = $conn->prepare("SELECT qr_code_key FROM person_details WHERE id = ?");
        $stmt->execute([$deleteId]);
        $personData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($personData) {
            $qrKey = $personData['qr_code_key'];
            $qrFilePath = "../qrcodes/person_$qrKey.png";
            
            // Delete related reports first
            $stmt = $conn->prepare("DELETE FROM report_details WHERE person_id = ?");
            $stmt->execute([$deleteId]);

            // Then delete the person from database
            $stmt = $conn->prepare("DELETE FROM person_details WHERE id = ?");
            $stmt->execute([$deleteId]);
            
            // If database deletion was successful, try to delete the QR code file
            if ($stmt->rowCount() > 0) {
                $fileDeleted = false;
                
                // Check if QR code file exists and delete it
                if (file_exists($qrFilePath)) {
                    if (unlink($qrFilePath)) {
                        $fileDeleted = true;
                    } else {
                        // Log the error but don't fail the entire operation
                        error_log("Warning: Could not delete QR code file: $qrFilePath");
                    }
                }
                
                // Commit the transaction
                $conn->commit();
                
                if ($fileDeleted) {
                    $message = "✅ Person, reports, and QR code file deleted successfully!";
                } else {
                    $message = "✅ Person and reports deleted successfully! (QR file may not exist or could not be removed)";
                }
                $person = null;
            } else {
                // Rollback if person deletion failed
                $conn->rollback();
                $message = "❌ Error: Person not found.";
            }
        } else {
            $conn->rollback();
            $message = "❌ Error: Person not found.";
        }
        
    } catch (Exception $e) {
        // Rollback transaction on any error
        $conn->rollback();
        $message = "❌ Error deleting person: " . $e->getMessage();
        error_log("Delete person error: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Person</title>
    <link rel="stylesheet" href="../assets/css/search.css">
    <script>
        function printQRCode(imgSrc, name, phone) {
            const win = window.open('', '_blank');
            win.document.write(`
                <html>
                <head>
                    <title>Print QR</title>
                    <style>
                        body { 
                            text-align: center; 
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            padding: 20px;
                            background: #f8fafc;
                        }
                        .print-container {
                            background: white;
                            padding: 30px;
                            border-radius: 15px;
                            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                            max-width: 400px;
                            margin: auto;
                        }
                        h2 { color: #4b5563; margin-bottom: 20px; }
                        .qr-image { 
                            border: 3px solid #667eea; 
                            border-radius: 12px; 
                            padding: 10px; 
                            margin: 20px 0;
                        }
                        .print-btn {
                            background: linear-gradient(135deg, #10b981, #059669);
                            color: white;
                            border: none;
                            padding: 12px 25px;
                            border-radius: 10px;
                            font-weight: 600;
                            cursor: pointer;
                            margin-top: 20px;
                        }
                        @media print {
                            .print-btn { display: none; }
                        }
                    </style>
                </head>
                <body>
                    <div class="print-container">
                        <h2>🔖 QR Code for ${name}</h2>
                        <p><strong>Phone:</strong> ${phone}</p>
                        <div class="qr-image">
                            <img src="${imgSrc}" width="200" height="200">
                        </div>
                        <button class="print-btn" onclick="window.print()">🖨️ Print QR Code</button>
                    </div>
                </body>
                </html>
            `);
            win.document.close();
        }

        function confirmDelete(form) {
            if (confirm("⚠️ Are you sure you want to delete this person and their reports?\n\nThis action will permanently remove:\n• Person record from database\n• All associated reports\n• QR code file from server\n\nThis action cannot be undone.")) {
                form.submit();
            }
        }
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>🔍 Search Person by Phone Number</h2>
        <p>Enter a phone number to find person details and QR code</p>
    </div>

    <form method="post" class="search-form">
        <div class="input-group">
            <input type="text" name="phone" placeholder="Enter phone number..." required>
        </div>
        <button type="submit" class="search-btn">Search</button>
    </form>

    <div class="result-section">
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <?php if ($person): ?>
            <div class="person-card">
                <div class="person-header">
                    <div class="person-title">
                        ✅ Person Found
                    </div>
                </div>

                <div class="person-details">
                    <div class="detail-item">
                        <div class="icon">👤</div>
                        <div class="label">Name:</div>
                        <div class="value"><?php echo htmlspecialchars($person['name']); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="icon">🎂</div>
                        <div class="label">Age:</div>
                        <div class="value"><?php echo htmlspecialchars($person['age']); ?></div>
                    </div>
                    <div class="detail-item">
                        <div class="icon">📞</div>
                        <div class="label">Phone:</div>
                        <div class="value"><?php echo htmlspecialchars($person['ph_no']); ?></div>
                    </div>
                </div>

                <?php
                $qrWebPath = "/Blood_Report/qrcodes/person_" . $person['qr_code_key'] . ".png";
                $qrLink = "http://localhost/Blood_Report/route_qr.php?person_id=" . $person['qr_code_key'];
                ?>

                <div class="qr-section">
                    <h4>📱 QR Code</h4>
                    <?php if (file_exists($_SERVER['DOCUMENT_ROOT'] . $qrWebPath)): ?>
                        <div class="qr-code">
                            <img src="<?php echo $qrWebPath; ?>" alt="QR Code" width="150">
                        </div>
                        <div class="action-buttons">
                            <button class="btn btn-primary" onclick="printQRCode('<?php echo $qrWebPath; ?>', '<?php echo addslashes($person['name']); ?>', '<?php echo $person['ph_no']; ?>')">
                                🖨️ Print QR Code
                            </button>
                            <a href="<?php echo $qrLink; ?>" target="_blank" class="btn btn-secondary">
                                🔗 View Reports
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="error-message">
                            ❌ QR Code image not found
                        </div>
                    <?php endif; ?>
                </div>

                <form method="post" onsubmit="event.preventDefault(); confirmDelete(this);">
                    <input type="hidden" name="delete_id" value="<?php echo $person['id']; ?>">
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-danger">
                            🗑️ Delete Person
                        </button>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>
</body>
</html>