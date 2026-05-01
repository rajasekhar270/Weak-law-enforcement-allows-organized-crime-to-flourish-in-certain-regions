<?php
// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>

<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>LEGACY PROTECT</span>
        </a>
        <div class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <ul class="nav-menu">
            <li><a href="index.php" class="nav-link"><i class="fas fa-home"></i> Home</a></li>
            <li><a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i> About</a></li>
            <li><a href="stats.php" class="nav-link"><i class="fas fa-chart-bar"></i> Statistics</a></li>
            <li><a href="cases.php" class="nav-link"><i class="fas fa-folder-open"></i> Cases</a></li>
            <li><a href="solutions.php" class="nav-link"><i class="fas fa-microchip"></i> Solutions</a></li>
            <li><a href="contact.php" class="nav-link"><i class="fas fa-envelope"></i> Contact</a></li>
        </ul>
        <div class="nav-auth">
            <?php if ($isLoggedIn): ?>
                <div class="user-menu">
                    <span class="user-name-small"><?php echo htmlspecialchars($userName); ?></span>
                    <a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="logout.php" class="nav-link logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php else: ?>
                <div class="auth-buttons">
                    <a href="login.php" class="nav-link login-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="register.php" class="nav-link register-link"><i class="fas fa-user-plus"></i> Register</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<style>
.nav-auth {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 15px;
}

.user-name-small {
    color: white;
    font-size: 0.9rem;
    padding: 5px 10px;
    background: rgba(255,255,255,0.1);
    border-radius: 20px;
}

.auth-buttons {
    display: flex;
    gap: 10px;
}

.login-link, .register-link {
    padding: 6px 15px;
    border-radius: 6px;
    transition: all 0.3s;
}

.login-link {
    background: transparent;
    border: 1px solid var(--alert-red);
}

.login-link:hover {
    background: var(--alert-red);
    color: white;
}

.register-link {
    background: var(--alert-red);
}

.register-link:hover {
    background: var(--red-dark);
}

.logout-btn:hover {
    color: var(--alert-red);
}

@media (max-width: 768px) {
    .nav-auth {
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
    }
    
    .user-menu, .auth-buttons {
        flex-direction: column;
        width: 100%;
        text-align: center;
    }
}
</style>