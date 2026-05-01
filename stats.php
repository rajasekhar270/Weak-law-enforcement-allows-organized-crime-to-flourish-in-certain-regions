<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crime Statistics | Law Enforcement</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
       <?php include('components/navbar.php'); ?>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>Crime Statistics Dashboard</h1>
                <p>Real-time crime data and predictive analytics</p>
            </div>
        </section>

        <section class="stats-dashboard">
            <div class="container">
                <div class="dashboard-grid">
                    <div class="chart-card">
                        <h3>Crime Trends (Monthly)</h3>
                        <canvas id="crimeTrendsChart"></canvas>
                    </div>
                    <div class="chart-card">
                        <h3>Crime Categories</h3>
                        <canvas id="crimeCategoriesChart"></canvas>
                    </div>
                    <div class="chart-card full-width">
                        <h3>Crime Heat Map</h3>
                        <div class="map-placeholder">
                            <i class="fas fa-map-marked-alt"></i>
                            <p>Interactive Crime Map - Updated Daily</p>
                            <img src="assets/images/crime-map.png" alt="Crime Map" onerror="this.src='https://via.placeholder.com/800x400/1a2a3a/offwhite?text=Crime+Heat+Map'">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="detailed-stats">
            <div class="container">
                <h2>Detailed Statistics</h2>
                <div class="stats-table-container">
                    <table class="stats-table">
                        <thead>
                            <tr>
                                <th>Crime Type</th>
                                <th>This Month</th>
                                <th>Previous Month</th>
                                <th>Change</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="stats-table-body">
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>

    <script src="js/main.js"></script>
    <script src="js/charts.js"></script>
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