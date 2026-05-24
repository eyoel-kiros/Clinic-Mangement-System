<?php
require_once '../includes/auth.php';
checkAuth(['doctor']);

$conn = getDBConnection();
$doctor_id = $_SESSION['doctor_id'];

// Get doctor's statistics using PDO
$stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$total_appointments = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(DISTINCT patient_id) FROM appointments WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$total_patients = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM prescriptions WHERE doctor_id = ?");
$stmt->execute([$doctor_id]);
$total_prescriptions = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Clinic Management System</title>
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
                <span class="welcome">Welcome, Dr. <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                <a href="index.php" class="nav-link"><i class="fas fa-user-md"></i> Doctor Panel</a>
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
            <h1><i class="fas fa-user-md"></i> Doctor Dashboard</h1>
            <p>Specialization: <?php echo htmlspecialchars($_SESSION['specialization']); ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $total_appointments; ?></h3>
                <p>Total Appointments</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $total_patients; ?></h3>
                <p>Total Patients</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-prescription"></i>
                <h3><?php echo $total_prescriptions; ?></h3>
                <p>Prescriptions Written</p>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-calendar-plus"></i> Create Appointment</h3>
                <p>Schedule a new appointment for a patient</p>
                <a href="appointments.php" class="btn">Schedule Appointment</a>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-prescription"></i> Write Prescription</h3>
                <p>Prescribe medication for a patient</p>
                <a href="prescriptions.php" class="btn">Write Prescription</a>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-comment-medical"></i> Add Comments</h3>
                <p>Add notes and comments for patients</p>
                <a href="comments.php" class="btn">Add Comments</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>Clinic Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
    </footer>
</body>
</html>