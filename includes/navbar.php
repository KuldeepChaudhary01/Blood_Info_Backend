<?php
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) exit();

$userRole = $_SESSION['role'];
$username = $_SESSION['username'] ?? 'User';
?>

<style>
.modern-navbar {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    color: white;
    padding: 0;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    border-bottom: 1px solid rgba(255,255,255,0.1);
    position: relative;
    overflow: hidden;
}

.modern-navbar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, 
        rgba(255,255,255,0.05) 0%, 
        rgba(255,255,255,0.02) 50%, 
        rgba(255,255,255,0.05) 100%);
    pointer-events: none;
}

.navbar-container {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 40px;
    position: relative;
    z-index: 1;
}

.navbar-left,
.navbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
}

.navbar-left {
    flex: 1;
}

.navbar-right {
    gap: 20px;
}

.nav-link {
    color: white;
    text-decoration: none;
    padding: 12px 20px;
    border-radius: 12px;
    font-weight: 500;
    font-size: 0.9em;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-link::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.nav-link:hover::before {
    left: 100%;
}

.nav-link:hover {
    background: rgba(255,255,255,0.15);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    border-color: rgba(255,255,255,0.3);
}

.nav-link.active {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: rgba(102, 126, 234, 0.3);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.nav-link.active:hover {
    background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
}

.nav-icon {
    font-size: 1.1em;
    opacity: 0.9;
}

.user-section {
    display: flex;
    align-items: center;
    gap: 15px;
    height: 100%;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 18px;
    background: rgba(255,255,255,0.1);
    border-radius: 25px;
    border: 1px solid rgba(255,255,255,0.15);
    backdrop-filter: blur(10px);
    height: 48px;
    box-sizing: border-box;
}

.user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.9em;
    box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.user-name {
    font-weight: 500;
    color: white;
    font-size: 0.9em;
}

.user-role {
    font-size: 0.75em;
    color: rgba(255,255,255,0.7);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.logout-form {
    margin: 0;
    display: flex;
    align-items: center;
}

.logout-btn {
    background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 500;
    font-size: 0.9em;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
    position: relative;
    overflow: hidden;
    height: 48px;
    box-sizing: border-box;
    margin: 0;
    vertical-align: middle;
}

.logout-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s;
}

.logout-btn:hover::before {
    left: 100%;
}

.logout-btn:hover {
    background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
}

.logout-btn:active {
    transform: translateY(0);
}

/* Role-based styling */
.role-indicator {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 10px;
    font-size: 0.7em;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-left: 8px;
}

.role-admin {
    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
    color: #d97706;
}

.role-reporter {
    background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
    color: white;
}

.role-qr_generator {
    background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
    color: white;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    .navbar-container {
        flex-direction: column;
        gap: 15px;
        padding: 15px 20px;
    }
    
    .navbar-left {
        flex-direction: column;
        width: 100%;
        gap: 10px;
    }
    
    .navbar-right {
        width: 100%;
        justify-content: center;
    }
    
    .nav-link {
        padding: 10px 15px;
        font-size: 0.85em;
        text-align: center;
    }
    
    .user-info {
        flex-direction: column;
        gap: 8px;
        text-align: center;
        height: auto;
    }
    
    .user-name {
        font-size: 0.85em;
    }
    
    .logout-btn {
        height: auto;
    }
}

@media (max-width: 480px) {
    .navbar-container {
        padding: 12px 15px;
    }
    
    .navbar-left {
        gap: 8px;
    }
    
    .nav-link {
        padding: 8px 12px;
        font-size: 0.8em;
    }
    
    .nav-icon {
        font-size: 1em;
    }
    
    .logout-btn {
        padding: 10px 16px;
        font-size: 0.85em;
    }
    
    .user-avatar {
        width: 28px;
        height: 28px;
        font-size: 0.8em;
    }
}

/* Smooth scrolling for mobile */
@media (max-width: 768px) {
    .navbar-left {
        overflow-x: auto;
        flex-direction: row;
        padding: 10px 0;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }
    
    .navbar-left::-webkit-scrollbar {
        display: none;
    }
    
    .nav-link {
        white-space: nowrap;
        flex-shrink: 0;
    }
}
</style>

<nav class="modern-navbar">
    <div class="navbar-container">
        <div class="navbar-left">
            <a href="../<?php
                echo match ($userRole) {
                    'ADMIN' => 'admin/dashboard.php',
                    'REPORTER' => 'reporter/dashboard.php',
                    'QR_GENERATOR' => 'qr/dashboard.php',
                    default => 'login.php'
                };
            ?>" class="nav-link">
                <span class="nav-icon">🏠</span>
                <span>Dashboard</span>
            </a>

            <?php if ($userRole === 'ADMIN'): ?>
                <a href="../admin/add_user.php" class="nav-link">
                    <span class="nav-icon">➕</span>
                    <span>Add User</span>
                </a>
                <a href="../admin/all_users.php" class="nav-link">
                    <span class="nav-icon">👥</span>
                    <span>View Users</span>
                </a>
                <a href="../admin/search_user.php" class="nav-link">
                    <span class="nav-icon">🔎</span>
                    <span>Search User</span>
                </a>
            <?php elseif ($userRole === 'REPORTER'): ?>
                <a href="../reporter/search_by_phone.php" class="nav-link">
                    <span class="nav-icon">🔎</span>
                    <span>Search Person by Phone</span>
                </a>
                <a href="../reporter/scan_qr.php" class="nav-link">
                    <span class="nav-icon">📷</span>
                    <span>Search Person by QR</span>
                </a>
            <?php elseif ($userRole === 'QR_GENERATOR'): ?>
                <a href="../qr/add_person.php" class="nav-link">
                    <span class="nav-icon">➕</span>
                    <span>Add Person</span>
                </a>
                <a href="../qr/search_person.php" class="nav-link">
                    <span class="nav-icon">🔍</span>
                    <span>Search Person</span>
                </a>
                <a href="../qr/all_persons.php" class="nav-link">
                    <span class="nav-icon">📋</span>
                    <span>All Persons</span>
                </a>
            <?php endif; ?>
        </div>

        <div class="navbar-right">
            <div class="user-section">
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                    <div>
                        <div class="user-name"><?php echo htmlspecialchars($username); ?></div>
                        <div class="user-role"><?php echo htmlspecialchars($userRole); ?></div>
                    </div>
                </div>
                <form action="../auth/logout.php" method="post" class="logout-form">
                    <button type="submit" class="logout-btn">
                        <span class="nav-icon">🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>