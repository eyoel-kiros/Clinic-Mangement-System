<?php
require_once 'config.php';

// Check if user is logged in and has specific role
function checkAuth($allowedRoles = []) {
    if (!isLoggedIn()) {
        $_SESSION['error'] = "Please login first";
        redirect('../login.php');
    }
    
    if (!empty($allowedRoles) && !in_array($_SESSION['role'], $allowedRoles)) {
        $_SESSION['error'] = "Unauthorized access";
        redirect('../index.php');
    }
}

// Login function
function login($username, $password) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] == 'patient') {
            $stmt = $conn->prepare("SELECT id, full_name FROM patients WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($patient) {
                $_SESSION['patient_id'] = $patient['id'];
                $_SESSION['full_name'] = $patient['full_name'];
            }
        } elseif ($user['role'] == 'doctor') {
            $stmt = $conn->prepare("SELECT id, full_name, specialization FROM doctors WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $doctor = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($doctor) {
                $_SESSION['doctor_id'] = $doctor['id'];
                $_SESSION['full_name'] = $doctor['full_name'];
                $_SESSION['specialization'] = $doctor['specialization'];
            }
        }
        return true;
    }
    return false;
}

// Register new patient
function registerPatient($data) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$data['username'], $data['email']]);
    if ($stmt->rowCount() > 0) {
        return "Username or email already exists";
    }
    
    try {
        $conn->beginTransaction();
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'patient')");
        $stmt->execute([$data['username'], $hashedPassword, $data['email']]);
        $user_id = $conn->lastInsertId();
        
        $stmt = $conn->prepare("INSERT INTO patients (user_id, full_name, dob, gender, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $data['full_name'], $data['dob'], $data['gender'], $data['phone'], $data['address']]);
        
        $conn->commit();
        return true;
    } catch(Exception $e) {
        $conn->rollBack();
        return "Error: " . $e->getMessage();
    }
}
?>