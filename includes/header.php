<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Management System</title>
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</span>
                    <a href="../index.php" class="nav-link <?php echo ($current_page == 'index.php' && strpos($_SERVER['PHP_SELF'], '/clinic_management/index.php') !== false) ? 'active' : ''; ?>">Home</a>
                    <a href="../about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                    <a href="../services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Our Services</a>
                    <a href="../contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                    <a href="../members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">Group Members</a>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <a href="index.php" class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? 'active' : ''; ?>"><i class="fas fa-cog"></i> Admin Panel</a>
                    <?php elseif ($_SESSION['role'] == 'doctor'): ?>
                        <a href="index.php" class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], '/doctor/') !== false) ? 'active' : ''; ?>"><i class="fas fa-user-md"></i> Doctor Panel</a>
                    <?php elseif ($_SESSION['role'] == 'patient'): ?>
                        <a href="index.php" class="nav-link <?php echo (strpos($_SERVER['PHP_SELF'], '/patient/') !== false) ? 'active' : ''; ?>"><i class="fas fa-user"></i> Patient Panel</a>
                    <?php endif; ?>
                    <a href="../logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <a href="../index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
                    <a href="../about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
                    <a href="../services.php" class="nav-link <?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Our Services</a>
                    <a href="../contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact Us</a>
                    <a href="../members.php" class="nav-link <?php echo ($current_page == 'members.php') ? 'active' : ''; ?>">Group Members</a>
                    <a href="../login.php" class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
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