<?php 
require_once 'includes/config.php'; 
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Services - Clinic Management System</title>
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
            <h1>Comprehensive Medical Care</h1>
            <p>Specialized healthcare solutions tailored to your unique needs.</p>
        </div>

        <div class="facility-grid">
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=400&q=80" alt="Cardiology">
                <div class="facility-card-content">
                    <h4>Cardiology</h4>
                    <p>Advanced heart care including diagnostics, treatment, and rehabilitation.</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=400&q=80" alt="Laboratory">
                <div class="facility-card-content">
                    <h4>Laboratory</h4>
                    <p>State-of-the-art diagnostic testing with quick and accurate results.</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?auto=format&fit=crop&w=400&q=80" alt="Pediatrics">
                <div class="facility-card-content">
                    <h4>Pediatrics</h4>
                    <p>Specialized medical care for infants, children, and adolescents.</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=400&q=80" alt="Surgery">
                <div class="facility-card-content">
                    <h4>General Surgery</h4>
                    <p>Minimally invasive procedures performed by expert surgeons.</p>
                </div>
            </div>
        </div>

        <div class="info-section">
            <div class="info-text">
                <h2>Patient-Centered Approach</h2>
                <p>We believe that effective treatment starts with listening. Our doctors take the time to understand your concerns and explain your options clearly. We utilize a multidisciplinary approach, ensuring that all aspects of your health are considered.</p>
                <p>Our facility is designed to be a healing environment, reducing stress and promoting faster recovery for all our patients.</p>
            </div>
            <div class="info-image">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80" alt="Patient Care">
            </div>
        </div>
    </div>
    <footer class="footer"><p>&copy; <?php echo date('Y'); ?> Clinic Management System</p></footer>
</body>
</html>
