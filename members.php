<?php
require_once 'includes/config.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Members - Clinic Management System</title>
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
        <div class="hero" style="text-align:center;">
            <h1>Group Members</h1>
            <table style="margin: 0 auto; border-collapse: separate; border-spacing: 0 8px; font-size: 1.15em;">
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Eyoel Kiros</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188085/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Girma Moges</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188190/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Robel Welday</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188615/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Muez Birhane</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188502/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Yohhanes Berhe</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188809/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Daniel Kidu</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/187994/16</td></tr>
                <tr><td style="padding: 0 18px; text-align: right; font-weight: 500;">Yonas Ekubay</td><td style="padding: 0 18px; text-align: left; color: #2a5298;">Ugr/188814/16</td></tr>
            </table>
        </div>

    </div>
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Clinic Management System</p>
    </footer>
</body>

</html>