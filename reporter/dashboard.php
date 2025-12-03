<!DOCTYPE html>
<html>
<head>
    <title>Reporter Dashboard</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
<div class="container">
    <div class="website-header">
        <div class="brand-container">
            <div class="brand-icon">🩸</div>
            <h1>Blood Info</h1>
            <p class="brand-subtitle">Healthcare Information System</p>
        </div>
    </div>

    <div class="dashboard-wrapper">
        <div class="dashboard-header">
            <div class="header-left">
                <div class="dashboard-icon">📰</div>
                <h2>Reporter Dashboard</h2>
                <p>Access patient records and manage information</p>
            </div>
            <div class="header-right">
                <form action="../auth/logout.php" method="post">
                    <button type="submit" class="btn btn-logout-top">🚪 Logout</button>
                </form>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">📱</div>
                <h3>Search by Phone</h3>
                <p>Find patient records using their phone number</p>
                <a href="search_by_phone.php" class="btn btn-primary">Search Person by Phone Number</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📷</div>
                <h3>Scan QR Code</h3>
                <p>Quickly access patient information by scanning their QR code</p>
                <a href="scan_qr.php" class="btn btn-secondary">Scan QR to Get Person</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>