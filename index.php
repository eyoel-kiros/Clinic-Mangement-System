<?php
require_once 'includes/config.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management System</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <span>Clinic Management System</span>
            </div>
            <div class="nav-menu">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
                    <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"><i class="fas fa-home"></i> Home</a>
                    <a href="about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                    <a href="services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Our Services</a>
                    <a href="contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                    <a href="members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">Group Members</a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin/index.php" class="nav-link"><i class="fas fa-cog"></i> Admin Panel</a>
                    <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                        <a href="doctor/index.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Panel</a>
                    <?php elseif ($_SESSION['role'] == 'patient'): ?>
                        <a href="patient/index.php" class="nav-link"><i class="fas fa-user"></i> Patient Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                    <a href="about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                    <a href="services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Our Services</a>
                    <a href="contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                    <a href="members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">Group Members</a>
                    <a href="login.php" class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>"> Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="hero">
            <h1>Advanced Healthcare Solutions</h1>
            <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 30px;">Dedicated to providing the highest quality medical care with state-of-the-art technology and compassionate professionals. Your health is our priority.</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="cta-buttons">
                    <a href="login.php" class="btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                </div>
            <?php else: ?>
                <div class="cta-buttons">
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="admin/index.php" class="btn"><i class="fas fa-cog"></i> Go to Admin Panel</a>
                    <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                        <a href="doctor/index.php" class="btn"><i class="fas fa-user-md"></i> Go to Doctor Panel</a>
                    <?php elseif ($_SESSION['role'] == 'patient'): ?>
                        <a href="patient/index.php" class="btn"><i class="fas fa-user"></i> Go to Patient Panel</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="info-section">
            <div class="info-text">
                <h2>Excellence in Modern Medicine</h2>
                <p>Our hospital is equipped with the latest diagnostic and surgical technologies. We believe in a holistic approach to patient care, ensuring that every individual receives personalized treatment plans tailored to their specific needs.</p>
                <p>From emergency services to specialized surgeries, our team of world-class doctors is available 24/7 to provide expert medical assistance and support for you and your family.</p>
            </div>
            <div class="info-image">
                <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?auto=format&fit=crop&w=800&q=80" alt="Modern Medical Facility">
            </div>
        </div>

        <h2 class="section-title">Our World-Class Facilities</h2>
        <div class="facility-grid">
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=400&q=80" alt="ICU">
                <div class="facility-card-content">
                    <h4>Advanced ICU</h4>
                    <p>24/7 critical care monitoring with life-support systems.</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=400&q=80" alt="Laboratory">
                <div class="facility-card-content">
                    <h4>Modern Lab</h4>
                    <p>Fully automated diagnostic testing for accurate results.</p>
                </div>
            </div>
            <div class="facility-card">
                <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=400&q=80" alt="Emergency">
                <div class="facility-card-content">
                    <h4>Emergency Care</h4>
                    <p>Rapid response trauma center open around the clock.</p>
                </div>
            </div>
        </div>

        <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-user-md"></i> For Doctors</h3>
                <p>Manage appointments, write prescriptions, and track patient progress with our comprehensive doctor panel.</p>
                <ul>
                    <li>Create and manage appointments</li>
                    <li>Write electronic prescriptions</li>
                    <li>Add patient notes and comments</li>
                    <li>View patient history</li>
                </ul>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-user"></i> For Patients</h3>
                <p>Access your medical information, view appointments, and manage your healthcare from anywhere.</p>
                <ul>
                    <li>View upcoming appointments</li>
                    <li>Access prescription history</li>
                    <li>Read doctor's notes</li>
                    <li>Update personal information</li>
                </ul>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-cog"></i> For Administrators</h3>
                <p>Manage clinic operations, create accounts, and oversee the entire system from the admin panel.</p>
                <ul>
                    <li>Create patient and doctor accounts</li>
                    <li>Manage user permissions</li>
                    <li>Generate reports</li>
                    <li>System configuration</li>
                </ul>
            </div>
        </div>
        <?php else: ?>
        <div class="dashboard-header">
            <h2>Quick Actions</h2>
        </div>

        <div class="stats-grid">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <div class="stat-card">
                    <i class="fas fa-user-plus"></i>
                    <h3>Create Patient</h3>
                    <p>Register new patient accounts</p>
                    <a href="admin/create_patient.php" class="btn">Go</a>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-user-md"></i>
                    <h3>Create Doctor</h3>
                    <p>Register new doctor accounts</p>
                    <a href="admin/create_doctor.php" class="btn">Go</a>
                </div>
                
            <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                <div class="stat-card">
                    <i class="fas fa-calendar-plus"></i>
                    <h3>Appointments</h3>
                    <p>Schedule new appointments</p>
                    <a href="doctor/appointments.php" class="btn">Manage</a>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-prescription"></i>
                    <h3>Prescriptions</h3>
                    <p>Write prescriptions for patients</p>
                    <a href="doctor/prescriptions.php" class="btn">Manage</a>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-comment-medical"></i>
                    <h3>Comments</h3>
                    <p>Add notes for patients</p>
                    <a href="doctor/comments.php" class="btn">Manage</a>
                </div>
                
            <?php elseif ($_SESSION['role'] == 'patient'): ?>
                <div class="stat-card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>My Appointments</h3>
                    <p>View scheduled appointments</p>
                    <a href="patient/appointments.php" class="btn">View</a>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-prescription-bottle-alt"></i>
                    <h3>My Prescriptions</h3>
                    <p>View medication history</p>
                    <a href="patient/prescriptions.php" class="btn">View</a>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-file-medical"></i>
                    <h3>Doctor Notes</h3>
                    <p>Read doctor's comments</p>
                    <a href="patient/comments.php" class="btn">View</a>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <p>Clinic Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
        <p>For support, contact: support@clinicmanagement.com</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>