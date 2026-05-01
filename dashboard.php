<?php
require_once 'config/db.php';
require_once 'config/auth.php';

$auth = new Auth();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$currentUser = $auth->getCurrentUser();

// Get dashboard statistics
$db = new Database();
$conn = $db->getConnection();

// Get case statistics
$statsQuery = "SELECT 
    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_cases,
    COUNT(CASE WHEN status = 'resolved' THEN 1 END) as resolved_cases,
    COUNT(CASE WHEN status = 'under-review' THEN 1 END) as pending_review
    FROM cases";
$statsStmt = $conn->prepare($statsQuery);
$statsStmt->execute();
$stats = $statsStmt->fetch();

// Get recent cases
$casesQuery = "SELECT * FROM cases ORDER BY created_at DESC LIMIT 5";
$casesStmt = $conn->prepare($casesQuery);
$casesStmt->execute();
$recentCases = $casesStmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Law Enforcement Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'components/navbar.php'; ?>

    <main>
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1><i class="fas fa-tachometer-alt"></i> Officer Dashboard</h1>
                <div class="user-info">
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($currentUser['first_name'] . ' ' . $currentUser['last_name']); ?></div>
                        <div class="user-rank"><?php echo htmlspecialchars($currentUser['rank_position']); ?> | <?php echo htmlspecialchars($currentUser['unit']); ?></div>
                    </div>
                    <i class="fas fa-user-circle" style="font-size: 2rem; color: var(--steel-blue);"></i>
                </div>
            </div>
            
            <div class="stats-row">
                <div class="stat-card">
                    <i class="fas fa-folder-open"></i>
                    <div class="stat-info">
                        <h3>Active Cases</h3>
                        <div class="stat-number"><?php echo $stats['active_cases'] ?? 0; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-check-circle"></i>
                    <div class="stat-info">
                        <h3>Resolved Cases</h3>
                        <div class="stat-number"><?php echo $stats['resolved_cases'] ?? 0; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock"></i>
                    <div class="stat-info">
                        <h3>Pending Review</h3>
                        <div class="stat-number"><?php echo $stats['pending_review'] ?? 0; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div class="stat-info">
                        <h3>Total Officers</h3>
                        <div class="stat-number">156</div>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-grid">
                <div class="dashboard-card full-width">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-line"></i> Case Activity</h3>
                        <select id="timeRange">
                            <option value="7">Last 7 Days</option>
                            <option value="30">Last 30 Days</option>
                            <option value="90">Last 90 Days</option>
                        </select>
                    </div>
                    <canvas id="activityChart"></canvas>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-bell"></i> Recent Alerts</h3>
                    </div>
                    <div class="alerts-list">
                        <div class="alert-item high">
                            <i class="fas fa-exclamation-triangle"></i>
                            <div>
                                <strong>High priority case assigned</strong>
                                <span>Bank Robbery Investigation - 2 hours ago</span>
                            </div>
                        </div>
                        <div class="alert-item medium">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Case status updated</strong>
                                <span>Cyber Fraud Network - Under Review</span>
                            </div>
                        </div>
                        <div class="alert-item low">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>Case resolved</strong>
                                <span>Vehicle Theft Ring - Closed</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3><i class="fas fa-tasks"></i> Recent Cases</h3>
                        <a href="cases.php" class="view-all">View all →</a>
                    </div>
                    <div class="assigned-cases">
                        <?php foreach ($recentCases as $case): ?>
                        <div class="case-item">
                            <div class="case-info">
                                <span class="case-id"><?php echo htmlspecialchars($case['case_number']); ?></span>
                                <span class="case-title"><?php echo htmlspecialchars($case['title']); ?></span>
                            </div>
                            <span class="priority-badge <?php echo $case['priority']; ?>">
                                <?php echo ucfirst($case['priority']); ?>
                            </span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
            <div class="quick-actions">
                <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                <div class="actions-grid">
                    <a href="cases.php" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        New Case
                    </a>
                    <a href="stats.php" class="action-btn">
                        <i class="fas fa-chart-bar"></i>
                        View Reports
                    </a>
                    <a href="contact.php" class="action-btn">
                        <i class="fas fa-file-alt"></i>
                        File Report
                    </a>
                    <a href="logout.php" class="action-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'components/footer.html'; ?>

    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
</body>
</html>