<?php
require_once '../includes/auth.php';
checkAuth(['admin']);

$conn = getDBConnection();

// Get statistics using PDO
$total_patients = $conn->query("SELECT COUNT(*) FROM patients")->fetchColumn();
$total_doctors = $conn->query("SELECT COUNT(*) FROM doctors")->fetchColumn();
$total_appointments = $conn->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clinic Management System</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <i class="fas fa-hospital"></i>
                <span>Clinic Management System</span>
            </div>
            <div class="nav-menu">
                <span class="welcome">Welcome, Admin</span>
                <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                <a href="index.php" class="nav-link"><i class="fas fa-cog"></i> Admin Panel</a>
                <a href="../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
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

        <div class="dashboard-header">
            <h1><i class="fas fa-cog"></i> Admin Dashboard</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $total_patients; ?></h3>
                <p>Total Patients</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-user-md"></i>
                <h3><?php echo $total_doctors; ?></h3>
                <p>Total Doctors</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $total_appointments; ?></h3>
                <p>Total Appointments</p>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-user-plus"></i> Create Patient Account</h3>
                <p>Register new patients in the system</p>
                <a href="create_patient.php" class="btn">Create Patient</a>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-user-md"></i> Create Doctor Account</h3>
                <p>Register new doctors in the system</p>
                <a href="create_doctor.php" class="btn">Create Doctor</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>Clinic Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
    </footer>
</body>
</html>