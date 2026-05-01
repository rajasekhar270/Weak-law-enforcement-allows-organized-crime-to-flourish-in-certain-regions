
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solutions | Law Enforcement</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
        <?php include('components/navbar.php'); ?>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>Technology Solutions</h1>
                <p>Innovative tools for modern law enforcement</p>
            </div>
        </section>

        <section class="solutions-grid">
            <div class="container">
                <div class="solutions-container">
                    <div class="solution-card">
                        <i class="fas fa-robot"></i>
                        <h3>AI Predictive Policing</h3>
                        <p>Machine learning algorithms analyze crime patterns to predict high-risk areas and times.</p>
                        <ul>
                            <li>85% accuracy in crime prediction</li>
                            <li>Real-time threat assessment</li>
                            <li>Resource optimization</li>
                        </ul>
                        <button class="btn-learn">Learn More</button>
                    </div>
                    <div class="solution-card">
                        <i class="fas fa-video"></i>
                        <h3>Smart Surveillance</h3>
                        <p>AI-powered camera systems with facial recognition and license plate reading.</p>
                        <ul>
                            <li>24/7 automated monitoring</li>
                            <li>Instant alert system</li>
                            <li>Cloud-based evidence storage</li>
                        </ul>
                        <button class="btn-learn">Learn More</button>
                    </div>
                    <div class="solution-card">
                        <i class="fas fa-mobile-alt"></i>
                        <h3>Mobile Command</h3>
                        <p>Officer mobile app for real-time data access and field reporting.</p>
                        <ul>
                            <li>Instant database queries</li>
                            <li>Digital evidence collection</li>
                            <li>Secure communication</li>
                        </ul>
                        <button class="btn-learn">Learn More</button>
                    </div>
                    <div class="solution-card">
                        <i class="fas fa-chart-line"></i>
                        <h3>Analytics Dashboard</h3>
                        <p>Comprehensive data visualization and performance tracking platform.</p>
                        <ul>
                            <li>Customizable reports</li>
                            <li>Predictive analytics</li>
                            <li>Performance metrics</li>
                        </ul>
                        <button class="btn-learn">Learn More</button>
                    </div>
                </div>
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