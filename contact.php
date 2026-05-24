<?php 
require_once 'includes/config.php'; 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Clinic Management System</title>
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
            <h1>We're Here for You</h1>
            <p>Reach out to us for appointments, inquiries, or emergency assistance.</p>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-map-marker-alt"></i> Visit Us</h3>
                <p>Mekelle, Ethiopia</p>
                <p>Our campus is easily accessible via public transport and offers ample free parking for patients.</p>
                <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=400&q=80" alt="Clinic Location" style="width:100%; border-radius:10px; margin-top:15px;">
            </div>
            
            <div class="card">
                <h3><i class="fas fa-clock"></i> Operating Hours</h3>
                <table style="width: 100%; border: none;">
                    <tr><td>Monday - Friday</td><td>8:00 AM - 8:00 PM</td></tr>
                    <tr><td>Saturday</td><td>9:00 AM - 5:00 PM</td></tr>
                    <tr><td>Sunday</td><td>10:00 AM - 2:00 PM</td></tr>
                    <tr><td colspan="2" style="color: #dc3545; font-weight: bold; padding-top: 15px;">Emergency: 24/7</td></tr>
                </table>
            </div>

            <div class="card">
                <h3><i class="fas fa-phone-alt"></i> Contact Details</h3>
                <p><strong>General Inquiries:</strong><br>+251 9000000</p>
                <p><strong>Appointment Desk:</strong><br>+251 9005678</p>
                <p><strong>Email:</strong><br>info@clinicpro.com</p>
            </div>
        </div>

        <div class="info-section">
            <div class="info-text">
                <h2>Emergency Services</h2>
                <p>Our Emergency Department is open 24 hours a day, 365 days a year. We are equipped to handle all types of medical emergencies with a dedicated trauma team on standby.</p>
                <p><strong>If you are experiencing a life-threatening emergency, please call 911 or your local emergency number immediately.</strong></p>
            </div>
            <div class="info-image">
                <img src="images/Mediacal_emergency.jpg" alt="Emergency Entrance">
            </div>
        </div>
    </div>
    <footer class="footer"><p>&copy; <?php echo date('Y'); ?> Clinic Management System</p></footer>
</body>
</html>
