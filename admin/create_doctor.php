<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = getDBConnection();
    
    // Sanitize inputs
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $email = sanitize($_POST['email']);
    $full_name = sanitize($_POST['full_name']);
    $specialization = sanitize($_POST['specialization']);
    $license = sanitize($_POST['license']);
    $phone = sanitize($_POST['phone'] ?? '');
    
    // Check if username or email exists using PDO
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Username or email already exists";
    } else {
        try {
            $conn->beginTransaction();
            // Insert user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'doctor')");
            $stmt->execute([$username, $hashedPassword, $email]);
            $user_id = $conn->lastInsertId();
            
            // Insert doctor
            $stmt = $conn->prepare("INSERT INTO doctors (user_id, full_name, specialization, license_number, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $full_name, $specialization, $license, $phone]);
            
            $conn->commit();
            $_SESSION['success'] = "Doctor account created successfully!";
        } catch(Exception $e) {
            $conn->rollBack();
            $_SESSION['error'] = "Error creating account: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Doctor - Clinic Management System</title>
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
        <div class="dashboard-header">
            <h1><i class="fas fa-user-md"></i> Create Doctor Account</h1>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>

        <div class="form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="specialization">Specialization *</label>
                    <input type="text" id="specialization" name="specialization" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="license">License Number *</label>
                    <input type="text" id="license" name="license" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" class="form-control">
                </div>
                
                <button type="submit" class="btn">Create Account</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>Clinic Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
    </footer>
    
    <script src="../js/script.js"></script>
</body>
</html>