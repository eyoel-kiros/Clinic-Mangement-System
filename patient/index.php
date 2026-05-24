<?php
require_once '../includes/auth.php';
checkAuth(['patient']);

$conn = getDBConnection();
$patient_id = $_SESSION['patient_id'];

// Get patient's statistics using PDO
$stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$total_appointments = $stmt->fetchColumn();

$stmt = $conn->prepare("SELECT COUNT(*) FROM prescriptions WHERE patient_id = ?");
$stmt->execute([$patient_id]);
$total_prescriptions = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard - Clinic Management System</title>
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
                <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Home</a>
                <a href="index.php" class="nav-link"><i class="fas fa-user"></i> Patient Panel</a>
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
            <h1><i class="fas fa-user"></i> Patient Dashboard</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $total_appointments; ?></h3>
                <p>Appointments</p>
            </div>
            
            <div class="stat-card">
                <i class="fas fa-prescription"></i>
                <h3><?php echo $total_prescriptions; ?></h3>
                <p>Prescriptions</p>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3><i class="fas fa-calendar-alt"></i> My Appointments</h3>
                <p>View all your scheduled appointments with doctors</p>
                <a href="appointments.php" class="btn">View Appointments</a>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-prescription-bottle-alt"></i> My Prescriptions</h3>
                <p>Access your prescription history and medication details</p>
                <a href="prescriptions.php" class="btn">View Prescriptions</a>
            </div>
            
            <div class="card">
                <h3><i class="fas fa-file-medical"></i> Doctor Notes</h3>
                <p>Read notes and comments from your doctors</p>
                <a href="comments.php" class="btn">View Notes</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>Clinic Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
    </footer>
</body>
</html>