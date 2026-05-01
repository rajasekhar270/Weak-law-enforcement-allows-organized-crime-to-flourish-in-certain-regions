<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Law Enforcement Dashboard | Home</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php include('components/navbar.php'); ?>

    <main>
        <section class="hero">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <h1>Protecting & Serving<br><span>With Excellence</span></h1>
                <p>Advanced law enforcement solutions for safer communities. Real-time data, predictive analytics, and community-driven policing.</p>
                <div class="hero-buttons">
                    <a href="stats.php" class="btn-primary">View Statistics <i class="fas fa-chart-line"></i></a>
                    <a href="contact.php" class="btn-secondary">Report Incident <i class="fas fa-exclamation-triangle"></i></a>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2>Key Features</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <i class="fas fa-chart-pie"></i>
                        <h3>Real-time Analytics</h3>
                        <p>Live crime statistics and predictive crime mapping for proactive policing.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-database"></i>
                        <h3>Case Management</h3>
                        <p>Centralized case tracking with automated updates and evidence management.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-shield-alt"></i>
                        <h3>Community Alerts</h3>
                        <p>Instant notifications and community engagement tools for safer neighborhoods.</p>
                    </div>
                    <div class="feature-card">
                        <i class="fas fa-robot"></i>
                        <h3>AI Threat Detection</h3>
                        <p>Machine learning algorithms for early threat identification and prevention.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="stats-preview">
            <div class="container">
                <h2>Current Crime Statistics</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-number" data-target="1247">0</div>
                        <div class="stat-label">Active Cases</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="89">0</div>
                        <div class="stat-label">Resolved (This Month)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="94">0</div>
                        <div class="stat-label">Clearance Rate (%)</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-target="156">0</div>
                        <div class="stat-label">Active Officers</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="alert-banner">
            <div class="alert-content">
                <i class="fas fa-bell"></i>
                <p><strong>ALERT:</strong> Increased patrol activity in downtown area due to recent incidents. Report suspicious activity immediately.</p>
                <button class="alert-close"><i class="fas fa-times"></i></button>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>

    <script src="js/main.js"></script>
    <!-- <script>
        fetch('components/navbar.html')
            .then(response => response.text())
            .then(data => document.getElementById('navbar-container').innerHTML = data);
        fetch('components/footer.html')
            .then(response => response.text())
            .then(data => document.getElementById('footer-container').innerHTML = data);
    </script> -->
</body>
</html>