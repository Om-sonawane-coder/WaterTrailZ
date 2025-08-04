<?php
require 'config.php';
if(!empty($_SESSION["id"])){
  $id = $_SESSION["id"];
  $result = mysqli_query($conn, "SELECT * FROM tb_user WHERE id = $id");
  $row = mysqli_fetch_assoc($result);
}
else{
  header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waterfall Management System</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://unpkg.com/ionicons@5.4.0/dist/ionicons.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var welcomeMessage = document.getElementById('welcome-message');
        setTimeout(function() {
            welcomeMessage.style.display = 'none';
        }, 2000); // Hide after 2 seconds
    });
</script>
</head>
<body>
    <header>
        <nav>
            <div class="nav-brand">WaterTrailz</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <li class="services-button"><a href="#services">Services</a></li>
                <div class="account-dropdown">
        <ion-icon name="person-circle-outline"></ion-icon>
        <div class="account-dropdown-content">
            <p>Welcome <?php echo $row["username"]; ?></p>
            <a href="logout.php" class="black-text">Logout</a>
        </div>
    </div>
</ul>
        </nav>
    </header>
    <main>
        <section id="home" class="video-section">
            <video id="playVideo" autoplay muted loop>
                <source src="waterfall.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div class="video-overlay">
                <h1>Your Ultimate Waterfall Experience</h1>
                <h1 id="welcome-message">Welcome <?php echo $row["firstname"]; ?></h1>
                <a href="cities.html" class="book-button">Book My Waterfall Trip</a>
            </div>
        </section>
        
        <section class="info-section">
            <div class="info-content">
                <p>All About Our Site<br>
                Waterfall safety control and data management provides an extensive suite of services to make your waterfalls experience safe and controlled. Our state-of-the-art data management system and safety protocols ensure that your waterfalls experience is not only thrilling but also controlled and secure.</p>
            </div>
            <div class="info-image">
                <img src="waterfall1.jpg" alt="Waterfall Info Image">
            </div>
        </section>
        
        <!-- Other sections like about, contact, and services can be added here -->
    </main>
    <footer>
        <div class="footer-content">
            <div class="footer-logo">WaterTrailz</div>
            <div class="footer-links">
                <div class="footer-link-column">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Use</a>
                </div>
                <div class="footer-link-column">
                    <a href="#">Facebook</a>
                    <a href="#">Twitter</a>
                </div>
                <div class="footer-link-column">
                    <a href="#">Instagram</a>
                    <a href="#">LinkedIn</a>
                </div>
            </div>
            <p class="footer-copyright">&copy; 2023 WaterTrailz</p>
        </div>
    </footer>
</body>
</html>
