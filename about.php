<?php 
require_once 'includes/config.php'; 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Clinic Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand"><i class="fas fa-hospital"></i> <span>Clinic Management System</span></div>
            <div class="nav-menu">
                <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                <a href="about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                <a href="services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Our Services</a>
                <a href="contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                <a href="members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">Group Members</a>
                <a href="login.php" class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <div class="hero">
            <h1>Our Legacy of Care</h1>
            <p>Providing world-class healthcare with compassion and excellence since 1995.</p>
        </div>

        <div class="info-section">
            <div class="info-text">
                <h2>A Tradition of Excellence</h2>
                <p>Founded over two decades ago, our clinic has grown from a small local practice into a leading healthcare institution. We have consistently invested in the latest medical technology and recruited top-tier specialists to ensure our patients receive the best possible care.</p>
                <p>Our commitment to medical excellence is matched only by our dedication to patient comfort and emotional well-being.</p>
            </div>
            <div class="info-image">
                <img src="images/hospital_lobby.jpg" alt="Clinic History">
            </div>
        </div>

        <h2 class="section-title">Our Core Values</h2>
        <div class="facility-grid">
            <div class="card" style="text-align: center;">
                <i class="fas fa-heart fa-3x" style="color: #2a5298; margin-bottom: 15px;"></i>
                <h3>Compassion</h3>
                <p>Treating every patient with the kindness and respect they deserve.</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-lightbulb fa-3x" style="color: #2a5298; margin-bottom: 15px;"></i>
                <h3>Innovation</h3>
                <p>Embracing new technologies to improve medical outcomes.</p>
            </div>
            <div class="card" style="text-align: center;">
                <i class="fas fa-shield-alt fa-3x" style="color: #2a5298; margin-bottom: 15px;"></i>
                <h3>Integrity</h3>
                <p>Maintaining the highest ethical standards in all our practices.</p>
            </div>
        </div>

        <div class="info-section" style="flex-direction: row-reverse;">
            <div class="info-text">
                <h2>Our Expert Team</h2>
                <p>Our medical staff consists of over 50 board-certified physicians across various specialties. Supported by a dedicated nursing team and administrative staff, we work together to provide a seamless healthcare experience.</p>
            </div>
            <div class="info-image">
                <img src="images/Medical_team.jpg" alt="Medical Team">
            </div>
        </div>
    </div>
    <footer class="footer"><p>&copy; <?php echo date('Y'); ?> Clinic Management System</p></footer>
</body>
</html>
