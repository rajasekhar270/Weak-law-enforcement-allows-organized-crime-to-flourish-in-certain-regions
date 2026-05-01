<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Law Enforcement</title>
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
                <h1>About Us</h1>
                <p>Committed to justice, innovation, and community safety</p>
            </div>
        </section>

        <section class="about-mission">
            <div class="container">
                <div class="about-grid">
                    <div class="about-text">
                        <h2>Our Mission</h2>
                        <p>To protect and serve with integrity, transparency, and innovation. We leverage cutting-edge technology and community partnerships to prevent crime, solve cases faster, and build safer neighborhoods.</p>
                        <h3>Core Values</h3>
                        <ul>
                            <li><i class="fas fa-gavel"></i> Integrity & Accountability</li>
                            <li><i class="fas fa-heart"></i> Community Partnership</li>
                            <li><i class="fas fa-microchip"></i> Technological Innovation</li>
                            <li><i class="fas fa-chart-line"></i> Data-Driven Policing</li>
                        </ul>
                    </div>
                    <div class="about-stats">
                        <div class="stat-box">
                            <div class="stat-num">500+</div>
                            <div class="stat-desc">Cases Solved Monthly</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-num">98%</div>
                            <div class="stat-desc">Response Rate</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-num">24/7</div>
                            <div class="stat-desc">Emergency Response</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="leadership">
            <div class="container">
                <h2>Leadership Team</h2>
                <div class="leadership-grid">
                    <div class="leader-card">
                        <img src="https://via.placeholder.com/200x200/1a2a3a/offwhite?text=Chief" alt="Chief">
                        <h3>Chief Michael Reynolds</h3>
                        <p>Police Chief</p>
                        <div class="leader-bio">35+ years of experience in law enforcement leadership.</div>
                    </div>
                    <div class="leader-card">
                        <img src="https://via.placeholder.com/200x200/1a2a3a/offwhite?text=Director" alt="Director">
                        <h3>Dr. Sarah Chen</h3>
                        <p>Director of Analytics</p>
                        <div class="leader-bio">PhD in Data Science, specializing in predictive policing.</div>
                    </div>
                    <div class="leader-card">
                        <img src="https://via.placeholder.com/200x200/1a2a3a/offwhite?text=Commander" alt="Commander">
                        <h3>Commander James O'Brien</h3>
                        <p>Community Relations</p>
                        <div class="leader-bio">Award-winning community policing advocate.</div>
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