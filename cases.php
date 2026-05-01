<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Active Cases | Law Enforcement</title>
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
                <h1>Active Cases</h1>
                <p>Track ongoing investigations and case status</p>
            </div>
        </section>

        <section class="cases-filters">
            <div class="container">
                <div class="filter-bar">
                    <input type="text" placeholder="Search cases..." id="caseSearch" class="search-input">
                    <select id="statusFilter" class="filter-select">
                        <option value="all">All Status</option>
                        <option value="active">Active</option>
                        <option value="under-review">Under Review</option>
                        <option value="cold">Cold Case</option>
                    </select>
                    <select id="priorityFilter" class="filter-select">
                        <option value="all">All Priority</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>
        </section>

        <section class="cases-list">
            <div class="container">
                <div class="cases-grid" id="casesGrid">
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
        
        loadCases();
    </script> -->
</body>
</html>