<!DOCTYPE html>
<html>
<head>
    <title>QR Generator Dashboard</title>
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
                <div class="dashboard-icon">📇</div>
                <h2>QR Generator Dashboard</h2>
                <p>Create and manage person profiles with QR codes</p>
            </div>
            <div class="header-right">
                <form action="../auth/logout.php" method="post">
                    <button type="submit" class="btn btn-logout-top">🚪 Logout</button>
                </form>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-icon">➕</div>
                <h3>Add New Person</h3>
                <p>Create a new person profile and generate their QR code</p>
                <a href="add_person.php" class="btn btn-primary">Add Person & Generate QR</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">🔍</div>
                <h3>Search Person</h3>
                <p>Find existing person profiles by phone number</p>
                <a href="search_person.php" class="btn btn-secondary">Search by Phone Number</a>
            </div>

            <div class="dashboard-card">
                <div class="card-icon">📄</div>
                <h3>View All Persons</h3>
                <p>Browse all person profiles you have created</p>
                <a href="all_persons.php" class="btn btn-info">View All Persons</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>