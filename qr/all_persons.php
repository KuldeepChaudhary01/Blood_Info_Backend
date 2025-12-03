<?php
session_start();
require_once '../includes/db.php';
require_once '../vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'QR_GENERATOR') {
    header("Location: ../login.php");
    exit();
}
include '../includes/navbar.php';
$qr_user_id = $_SESSION['user_id'];

// S3 config from env
$s3Bucket   = getenv('S3_BUCKET') ?: 'blood-report-qr-storage';
$awsRegion  = getenv('AWS_REGION') ?: 'ap-south-1';

$s3 = new S3Client([
    'version' => 'latest',
    'region'  => $awsRegion,
]);

function getPresignedUrl($s3, $bucket, $key, $expires = '+30 minutes') {
    try {
        $cmd = $s3->getCommand('GetObject', ['Bucket' => $bucket, 'Key' => $key]);
        $request = $s3->createPresignedRequest($cmd, $expires);
        return (string) $request->getUri();
    } catch (Exception $e) {
        error_log("Presign URL error for $key: " . $e->getMessage());
        return null;
    }
}

$message = "";

// Handle delete (delete DB rows and S3 object)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = intval($_POST['delete_id']);

    try {
        $conn->beginTransaction();

        // get qr_key for this person and check ownership
        $stmt = $conn->prepare("SELECT qr_code_key FROM person_details WHERE id = ? AND created_by = ?");
        $stmt->execute([$deleteId, $qr_user_id]);
        $person = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($person) {
            $qrKey = $person['qr_code_key'];
            $s3Key = "qrcodes/person_{$qrKey}.png";

            // Delete related reports
            $stmt = $conn->prepare("DELETE FROM report_details WHERE person_id = ?");
            $stmt->execute([$deleteId]);

            // Delete person row
            $stmt = $conn->prepare("DELETE FROM person_details WHERE id = ? AND created_by = ?");
            $stmt->execute([$deleteId, $qr_user_id]);

            if ($stmt->rowCount() > 0) {
                // Attempt to delete from S3 (don't fail operation if S3 deletion fails)
                $fileDeleted = false;
                try {
                    $s3->deleteObject(['Bucket' => $s3Bucket, 'Key' => $s3Key]);
                    $fileDeleted = true;
                } catch (AwsException $e) {
                    error_log("S3 delete error for $s3Key: " . $e->getMessage());
                    $fileDeleted = false;
                }

                $conn->commit();
                $message = $fileDeleted ? "✅ Person, reports, and QR code deleted (S3)!" : "✅ Person and reports deleted (QR not removed from S3).";
            } else {
                $conn->rollback();
                $message = "❌ Error: Person not found or you don't have permission to delete.";
            }
        } else {
            $conn->rollback();
            $message = "❌ Error: Person not found or you don't have permission to delete.";
        }
    } catch (Exception $e) {
        $conn->rollback();
        $message = "❌ Error deleting person: " . $e->getMessage();
        error_log("Delete person error: " . $e->getMessage());
    }
}

// fetch persons
$stmt = $conn->prepare("SELECT * FROM person_details WHERE created_by = ? ORDER BY id DESC");
$stmt->execute([$qr_user_id]);
$persons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Added Persons</title>
    <link rel="stylesheet" href="../assets/css/all_persons.css">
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

        function confirmDelete(form) {
            if (confirm("⚠️ Are you sure you want to delete this person and their reports?\n\nThis action will permanently remove:\n• Person record from database\n• All associated reports\n• QR code file from server\n\nThis action cannot be undone.")) {
                form.submit();
            }
        }

        function filterPersons() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const tableRows = document.querySelectorAll('.persons-table tbody tr');
            tableRows.forEach(row => {
                const name = row.querySelector('.person-name').textContent.toLowerCase();
                const phone = row.querySelector('.person-phone').textContent.toLowerCase();
                if (name.includes(searchTerm) || phone.includes(searchTerm)) row.style.display = ''; else row.style.display = 'none';
            });
        }
    </script>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📋 All Persons Added by You</h2>
        <p>Manage and view all persons you've added to the system</p>
    </div>

    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($persons); ?></div>
            <div class="stat-label">Total Persons</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($persons); ?></div>
            <div class="stat-label">QR Codes Generated</div>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo strpos($message, '❌') !== false ? 'error' : 'success'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (count($persons) === 0): ?>
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>No Persons Added Yet</h3>
            <p>You haven't added any persons to the system yet. Start by adding your first person!</p>
            <a href="add_person.php" class="btn">➕ Add Your First Person</a>
        </div>
    <?php else: ?>
        <div class="search-filter">
            <input type="text" id="searchInput" class="search-input" placeholder="🔍 Search by name or phone number..." onkeyup="filterPersons()">
        </div>

        <div class="persons-table-container">
            <table class="persons-table">
                <thead>
                    <tr>
                        <th>🆔 ID</th>
                        <th>👤 Name</th>
                        <th>🎂 Age</th>
                        <th>📞 Phone</th>
                        <th>📱 QR Code</th>
                        <th>🔗 Quick Link</th>
                        <th>⚙️ Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($persons as $person): ?>
                        <?php
                            $qrKey = $person['qr_code_key'];
                            $s3Key = "qrcodes/person_{$qrKey}.png";
                            $qrUrl = getPresignedUrl($s3, $s3Bucket, $s3Key, '+30 minutes');
                            if (!$qrUrl) $qrUrl = '../assets/img/placeholder.png';
                            $qrLink = "../route_qr.php?person_id=" . urlencode($qrKey);
                        ?>
                        <tr>
                            <td data-label="ID"><div class="person-id">#<?php echo $person['id']; ?></div></td>
                            <td data-label="Name"><div class="person-name"><span>👤</span> <?php echo htmlspecialchars($person['name']); ?></div></td>
                            <td data-label="Age"><div class="person-age"><?php echo htmlspecialchars($person['age']); ?> years</div></td>
                            <td data-label="Phone"><div class="person-phone"><?php echo htmlspecialchars($person['ph_no']); ?></div></td>
                            <td data-label="QR Code" class="qr-cell">
                                <div class="qr-code-mini">
                                    <img src="<?php echo htmlspecialchars($qrUrl); ?>" alt="QR Code" width="50" height="50">
                                </div>
                            </td>
                            <td data-label="Quick Link"><a href="<?php echo $qrLink; ?>" target="_blank" class="qr-link">🔗 View Reports</a></td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <button class="btn btn-primary" onclick="printQRCode('<?php echo htmlspecialchars($qrUrl); ?>', '<?php echo addslashes($person['name']); ?>', '<?php echo addslashes($person['ph_no']); ?>')">🖨️ Print</button>
                                    <a href="<?php echo $qrLink; ?>" target="_blank" class="btn btn-secondary">👁️ View</a>
                                    <form method="post" onsubmit="event.preventDefault(); confirmDelete(this);" style="display:inline;">
                                        <input type="hidden" name="delete_id" value="<?php echo $person['id']; ?>">
                                        <button type="submit" class="btn btn-danger">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>
</body>
</html>
