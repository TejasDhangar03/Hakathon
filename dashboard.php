<!DOCTYPE html>
<html lang="en">
<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit;
}

// Fetch the username from the session
$username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest';

// Prevent caching of the page
header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="shortcut icon" href="https://icons.veryicon.com/png/o/education-technology/school-general-icon/student-information.png" type="image/x-icon">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Styles -->
    <link rel="shortcut icon" href="./hacker.png" />
    <style>
        
        #content {
            margin-top: 250px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="dashboard-header">
            <!-- H1 Dashboard and Welcome Message -->
            <h1 class="pe-3">Dashboard</h1>
            <nav class="navbar navbar-expand-lg navbar-light bg-white">
                <!-- <a class="navbar-brand" href="#">Your Brand</a> -->

                <!-- Hamburger menu (visible on small screens) -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navbar content -->
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <!-- Dropdown menu for larger screens -->
                        <li class="nav-item dropdown d-none d-lg-block">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person"></i> Welcome, <?php echo $username; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>

                        <!-- Hamburger menu content for small screens -->
                        <li class="nav-item d-lg-none">
                            <a class="nav-link" href="profile.php"><i class="bi bi-person"></i> Profile</a>
                        </li>
                        <li class="nav-item d-lg-none">
                            <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            </nav>

        </div>

        <div id="content">
            <div class="row" id="quotes-container">
                <!-- Quotes will be loaded here -->
            </div>
            <div class="d-grid gap-2 col-6 mx-auto">
                <a class="btn btn-primary" type="button" href="index.html">Theory</a>
                <a class="btn btn-primary" type="button" href="practical.php">Practical</a>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <!-- Fetch Quotes -->
    <script>
        // Function to fetch quotes from the PHP file
        function loadQuoteOfTheDay() {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'get_quotes.php', true);
            xhr.onload = function() {
                try {
                    const quote = JSON.parse(xhr.responseText);
                    const container = document.getElementById('quotes-container');
                    container.innerHTML = `
                        <div class="mb-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <blockquote class="blockquote mb-0">
                                        <p>${quote.quote_text}</p>
                                        <footer class="blockquote-footer">${quote.author}</footer>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    `;
                } catch (e) {
                    console.error('Error parsing JSON:', e);
                    console.error('Response received:', xhr.responseText);
                }
            };
            xhr.send();
        }

        // Load the quote of the day when the page loads
        window.onload = loadQuoteOfTheDay;
    </script>
</body>

</html>