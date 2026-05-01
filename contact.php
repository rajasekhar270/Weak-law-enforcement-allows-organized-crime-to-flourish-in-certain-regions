<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Reports | Law Enforcement</title>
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
                <h1>Contact & Incident Reporting</h1>
                <p>Report incidents or get in touch with our team</p>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="contact-grid">
                    <div class="contact-info">
                        <h2>Emergency Contacts</h2>
                        <div class="emergency-box">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <h3>Emergency</h3>
                                <p class="emergency-number">911</p>
                            </div>
                        </div>
                        <div class="emergency-box">
                            <i class="fas fa-phone"></i>
                            <div>
                                <h3>Non-Emergency</h3>
                                <p>(555) 123-4567</p>
                            </div>
                        </div>
                        <div class="emergency-box">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h3>Email</h3>
                                <p>tips@lawenforcement.gov</p>
                            </div>
                        </div>
                        <div class="emergency-box">
                            <i class="fas fa-building"></i>
                            <div>
                                <h3>Headquarters</h3>
                                <p>123 Justice Way, Metro City, 90210</p>
                            </div>
                        </div>
                    </div>
                    <div class="contact-form">
                        <h2>Report an Incident</h2>
                        <form id="incidentForm">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone">
                            </div>
                            <div class="form-group">
                                <label for="incidentType">Incident Type</label>
                                <select id="incidentType" name="incidentType" required>
                                    <option value="">Select incident type</option>
                                    <option value="theft">Theft / Robbery</option>
                                    <option value="assault">Assault</option>
                                    <option value="vandalism">Vandalism</option>
                                    <option value="suspicious">Suspicious Activity</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="location">Location of Incident</label>
                                <input type="text" id="location" name="location" required>
                            </div>
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn-submit">Submit Report <i class="fas fa-paper-plane"></i></button>
                        </form>
                        <div id="formMessage" class="form-message"></div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div id="footer-container"></div>

    <script src="js/main.js"></script>
    <script src="js/form.js"></script>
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
