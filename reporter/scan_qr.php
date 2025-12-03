<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'REPORTER') {
    header("Location: ../login.php");
    exit();
}
include '../includes/navbar.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>📷 QR Code Scanner</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <link rel="stylesheet" href="../assets/css/scaner.css">
    
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📷 QR Code Scanner</h2>
        <p>Scan QR codes to quickly access patient reports</p>
    </div>

    <div class="instructions">
        <h3>📋 How to Use</h3>
        <ul>
            <li data-step="1">Position the QR code within the scanning area</li>
            <li data-step="2">Ensure good lighting and stable camera</li>
            <li data-step="3">Wait for automatic detection and redirection</li>
        </ul>
    </div>

    <div class="scanner-section">
        <div class="scanner-container">
            <div id="reader"></div>
            <div class="scanner-overlay"></div>
        </div>
        
        <div class="loading-spinner" id="loadingSpinner"></div>
        
        <div class="controls">
            <button class="btn btn-primary" onclick="startScanner()" id="startBtn">
                📷 Start Scanner
            </button>
            <button class="btn btn-secondary" onclick="stopScanner()" id="stopBtn" style="display: none;">
                🛑 Stop Scanner
            </button>
        </div>
    </div>

    <div class="status-section">
        <div id="status" class="status-message info" style="display: none;">
            Ready to scan QR codes
        </div>
    </div>

    <div class="tips-section">
        <h4>💡 Tips for Better Scanning</h4>
        <p>• Hold your device steady and ensure the QR code is well-lit • Clean your camera lens if the scanner has trouble focusing • Make sure the entire QR code is visible within the scanning frame</p>
    </div>

    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
</div>

<script>
let html5QrcodeScanner = null;
let isScanning = false;

function showStatus(message, type = 'info') {
    const statusElement = document.getElementById('status');
    statusElement.textContent = message;
    statusElement.className = `status-message ${type}`;
    statusElement.style.display = 'block';
    
    // Auto-hide after 3 seconds for non-error messages
    if (type !== 'error') {
        setTimeout(() => {
            statusElement.style.display = 'none';
        }, 3000);
    }
}

function showLoading(show) {
    const spinner = document.getElementById('loadingSpinner');
    spinner.style.display = show ? 'block' : 'none';
}

function onScanSuccess(decodedText, decodedResult) {
    console.log(`QR matched: ${decodedText}`);
    
    showStatus('✅ QR Code detected! Redirecting...', 'success');
    showLoading(true);
    
    try {
        const url = new URL(decodedText);
        const qrKey = url.searchParams.get("person_id");

        if (qrKey) {
            // Stop the scanner before redirecting
            stopScanner();
            
            // Add a small delay for better UX
            setTimeout(() => {
                window.location.href = "../route_qr.php?person_id=" + encodeURIComponent(qrKey);
            }, 1000);
        } else {
            showStatus('❌ Invalid QR Code format. Please try again.', 'error');
            showLoading(false);
        }
    } catch (error) {
        showStatus('❌ Invalid QR Code. Please scan a valid medical report QR code.', 'error');
        showLoading(false);
    }
}

function onScanFailure(error) {
    // Only show errors that aren't just "no QR code found"
    if (error && !error.includes('NotFoundException')) {
        console.log('Scan error:', error);
    }
}

function startScanner() {
    if (isScanning) return;
    
    showLoading(true);
    showStatus('🔍 Initializing camera...', 'info');
    
    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader", 
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0,
            showTorchButtonIfSupported: true,
            showZoomSliderIfSupported: true,
            defaultZoomValueIfSupported: 2
        }
    );
    
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    
    isScanning = true;
    document.getElementById('startBtn').style.display = 'none';
    document.getElementById('stopBtn').style.display = 'inline-flex';
    
    showLoading(false);
    showStatus('📷 Camera ready! Position QR code in the frame', 'info');
}

function stopScanner() {
    if (!isScanning) return;
    
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear();
        html5QrcodeScanner = null;
    }
    
    isScanning = false;
    document.getElementById('startBtn').style.display = 'inline-flex';
    document.getElementById('stopBtn').style.display = 'none';
    
    showStatus('🛑 Scanner stopped', 'info');
    showLoading(false);
}

// Auto-start scanner when page loads
window.addEventListener('load', function() {
    setTimeout(startScanner, 500);
});

// Handle page visibility changes
document.addEventListener('visibilitychange', function() {
    if (document.hidden && isScanning) {
        stopScanner();
    }
});

// Handle beforeunload to clean up scanner
window.addEventListener('beforeunload', function() {
    if (isScanning) {
        stopScanner();
    }
});
</script>
</body>
</html>