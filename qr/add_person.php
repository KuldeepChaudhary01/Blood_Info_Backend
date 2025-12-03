<?php
session_start();
require_once '../includes/db.php';
require_once '../vendor/autoload.php';
require_once '../includes/phpqrcode/qrlib.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'QR_GENERATOR') {
    header("Location: ../login.php");
    exit();
}

include '../includes/navbar.php';

// Environment / S3 config
$s3Bucket   = getenv('S3_BUCKET') ?: 'blood-report-qr-storage';
$awsRegion  = getenv('AWS_REGION') ?: 'ap-south-1';
$appBaseUrl = getenv('APP_BASE_URL') ?: 'http://localhost/Blood_Report';

$s3 = new S3Client([
    'version' => 'latest',
    'region'  => $awsRegion,
    // credentials are picked up from instance role automatically (recommended)
]);

// helper: presigned URL
function getPresignedUrl($s3, $bucket, $key, $expires = '+2 hours') {
    try {
        $cmd = $s3->getCommand('GetObject', ['Bucket' => $bucket, 'Key' => $key]);
        $request = $s3->createPresignedRequest($cmd, $expires);
        return (string)$request->getUri();
    } catch (Exception $e) {
        error_log("Presign URL error for $key: " . $e->getMessage());
        return null;
    }
}

$message = "";
$qrPath = "";
$qrWebPath = "";
$qrKey = "";
$name = "";
$phone = "";
$age = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $phone = trim($_POST['phone'] ?? '');
    $created_by = $_SESSION['user_id'];

    // validation
    if ($name === '' || $phone === '' || $age <= 0) {
        $message = "❌ Please provide valid name, age and phone.";
    } else {
        // Check if phone number already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM person_details WHERE ph_no = ?");
        $stmt->execute([$phone]);
        $exists = $stmt->fetchColumn();

        if ($exists > 0) {
            $message = "⚠️ Person with this phone number already exists!";
        } else {
            $qrKey = uniqid('', true); // a little more unique
            $qrText = rtrim($appBaseUrl, '/') . "/route_qr.php?person_id=" . urlencode($qrKey);

            // Generate QR into temp file
            $tmpFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "person_{$qrKey}.png";
            QRcode::png($qrText, $tmpFile, QR_ECLEVEL_L, 4);

            $s3Key = "qrcodes/person_{$qrKey}.png";

            // Upload to S3
            try {
                $s3->putObject([
                    'Bucket'     => $s3Bucket,
                    'Key'        => $s3Key,
                    'SourceFile' => $tmpFile,
                    'ContentType'=> 'image/png'
                ]);
            } catch (AwsException $e) {
                @unlink($tmpFile);
                $message = "❌ S3 upload failed: " . $e->getMessage();
                goto end_post;
            }

            // Cleanup local temp file
            @unlink($tmpFile);

            // Insert DB record
            $stmt = $conn->prepare("INSERT INTO person_details (name, age, ph_no, created_by, qr_code_key) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $age, $phone, $created_by, $qrKey])) {
                // Generate presigned URL for immediate display (2 hours)
                $qrPath = getPresignedUrl($s3, $s3Bucket, $s3Key, '+2 hours');
                $qrWebPath = $qrPath;
                $message = "✅ Person added and QR uploaded to S3!";
            } else {
                $message = "❌ Error adding person to DB.";
            }
        }
    }
}

end_post:
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Person & Generate QR</title>
    <link rel="stylesheet" href="../assets/css/add_person.css">
    <script>
        function printQRCode(imgSrc, name, phone) {
            const win = window.open('', '_blank');
            win.document.write(`
                <html>
                <head>
                    <title>Print QR Code</title>
                    <style>
                        body { text-align: center; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; background: #f8fafc; }
                        .print-container { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 450px; margin: auto; }
                        h2 { color: #10b981; margin-bottom: 20px; font-size: 1.8em; }
                        .person-info { background: #f8fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px; }
                        .qr-image { border: 3px solid #10b981; border-radius: 15px; padding: 15px; margin: 20px 0; display: inline-block; background: white; }
                        .print-btn { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 15px 30px; border-radius: 12px; font-weight: 600; cursor: pointer; margin-top: 20px; font-size: 1.1em; }
                        @media print { .print-btn { display: none; } body { background: white; } }
                    </style>
                </head>
                <body>
                    <div class="print-container">
                        <h2>🔖 QR Code for ${name}</h2>
                        <div class="person-info">
                            <p><strong>👤 Name:</strong> ${name}</p>
                            <p><strong>📞 Phone:</strong> ${phone}</p>
                        </div>
                        <div class="qr-image">
                            <img src="${imgSrc}" width="200" height="200" alt="QR Code">
                        </div>
                        <p style="color: #6b7280; font-size: 0.9em; margin-top: 15px;">Scan this QR code to view blood reports</p>
                        <button class="print-btn" onclick="window.print()">🖨️ Print QR Code</button>
                    </div>
                </body>
                </html>
            `);
            win.document.close();
        }
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>➕ Add New Person</h2>
        <p>Create a new person record and generate their QR code</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : (strpos($message, '⚠️') !== false ? 'warning' : 'success'); ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form method="post">
            <div class="form-grid">
                <div class="input-group">
                    <label for="name">👤 Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter full name..." required value="<?php echo htmlspecialchars($name); ?>">
                </div>
                <div class="input-group">
                    <label for="age">🎂 Age</label>
                    <input type="number" id="age" name="age" placeholder="Enter age..." min="1" max="120" required value="<?php echo htmlspecialchars($age); ?>">
                </div>
                <div class="input-group">
                    <label for="phone">📞 Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter phone number..." required value="<?php echo htmlspecialchars($phone); ?>">
                </div>
            </div>

            <button type="submit" class="submit-btn">✨ Add Person & Generate QR Code</button>
        </form>
    </div>

    <?php if (!empty($qrPath)): ?>
        <div class="qr-result">
            <div class="qr-header"><h3>🎉 QR Code Generated Successfully!</h3></div>
            <div class="qr-content">
                <div class="qr-details">
                    <div class="detail-row"><div class="icon">👤</div><div class="label">Name:</div><div class="value"><?php echo htmlspecialchars($name); ?></div></div>
                    <div class="detail-row"><div class="icon">🎂</div><div class="label">Age:</div><div class="value"><?php echo htmlspecialchars($age); ?></div></div>
                    <div class="detail-row"><div class="icon">📞</div><div class="label">Phone:</div><div class="value"><?php echo htmlspecialchars($phone); ?></div></div>
                    <div class="detail-row"><div class="icon">🔗</div><div class="label">QR Link:</div>
                        <div class="value"><a href="<?php echo htmlspecialchars($qrText ?? '#'); ?>" target="_blank" class="qr-link">View Reports 🔗</a></div>
                    </div>
                </div>
                <div class="qr-code-container">
                    <div class="qr-code"><img src="<?php echo htmlspecialchars($qrPath); ?>" alt="QR Code" width="180" height="180"></div>
                </div>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="printQRCode('<?php echo htmlspecialchars($qrWebPath); ?>', '<?php echo addslashes($name); ?>', '<?php echo addslashes($phone); ?>')">🖨️ Print QR Code</button>
                <a href="<?php echo htmlspecialchars($qrText); ?>" target="_blank" class="btn btn-secondary">🔗 View Reports</a>
            </div>
        </div>
    <?php endif; ?>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>
</body>
</html>
