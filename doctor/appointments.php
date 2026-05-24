<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['doctor']);


$conn = getDBConnection();
$doctor_id = $_SESSION['doctor_id'];

// Handle delete appointment
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ? AND doctor_id = ?");
    if ($stmt->execute([$delete_id, $doctor_id])) {
        $_SESSION['success'] = "Appointment deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete appointment.";
    }
    header("Location: appointments.php");
    exit();
}

// Handle update appointment
if (isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $stmt = $conn->prepare("UPDATE appointments SET appointment_date = ?, appointment_time = ?, reason = ?, status = ? WHERE id = ? AND doctor_id = ?");
    if ($stmt->execute([
        $_POST['appointment_date'],
        $_POST['appointment_time'],
        $_POST['reason'],
        $_POST['status'],
        $update_id,
        $doctor_id
    ])) {
        $_SESSION['success'] = "Appointment updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update appointment.";
    }
    header("Location: appointments.php");
    exit();
}

// Handle search
$search_patient = isset($_GET['search_patient']) ? trim($_GET['search_patient']) : '';

// Handle form submission for new appointment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason, status) 
            VALUES (?, ?, ?, ?, ?, 'Scheduled')
        ");
        $stmt->execute([
            $_POST['patient_id'],
            $doctor_id,
            $_POST['appointment_date'],
            $_POST['appointment_time'],
            $_POST['reason']
        ]);
        
        $_SESSION['success'] = "Appointment created successfully!";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error creating appointment: " . $e->getMessage();
    }
}

// Get all patients
$stmt = $conn->prepare("SELECT id, full_name FROM patients ORDER BY full_name");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Get doctor's appointments (with optional search)
if ($search_patient !== '') {
    $stmt = $conn->prepare("
        SELECT a.*, p.full_name as patient_name 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.doctor_id = ? AND p.full_name LIKE ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute([$doctor_id, "%$search_patient%"]);
} else {
    $stmt = $conn->prepare("
        SELECT a.*, p.full_name as patient_name 
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        WHERE a.doctor_id = ? 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC
    ");
    $stmt->execute([$doctor_id]);
}
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-calendar-plus"></i> Manage Appointments</h1>
</div>

<div class="card-grid">
    <div class="card">
        <h3><i class="fas fa-plus-circle"></i> Create New Appointment</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label for="patient_id">Patient *</label>
                <select id="patient_id" name="patient_id" class="form-control" required>
                    <option value="">Select Patient</option>
                    <?php foreach ($patients as $patient): ?>
                        <option value="<?php echo $patient['id']; ?>">
                            <?php echo htmlspecialchars($patient['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="appointment_date">Date *</label>
                <input type="date" id="appointment_date" name="appointment_date" class="form-control" required 
                       min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="form-group">
                <label for="appointment_time">Time *</label>
                <input type="time" id="appointment_time" name="appointment_time" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="reason">Reason *</label>
                <textarea id="reason" name="reason" class="form-control" rows="3" required></textarea>
            </div>
            
            <button type="submit" class="btn">Schedule Appointment</button>
        </form>
    </div>
    
    <div class="card">
        <h3><i class="fas fa-info-circle"></i> Instructions</h3>
        <ul>
            <li>Select a patient from the dropdown list</li>
            <li>Choose a future date for the appointment</li>
            <li>Select an appropriate time</li>
            <li>Briefly describe the reason for the appointment</li>
            <li>Patients will be able to view their appointments</li>
        </ul>
    </div>
</div>

<div class="table-container">
    <h2>All Appointments</h2>
    <form method="GET" action="" style="margin-bottom: 15px; display: flex; gap: 8px; align-items: center;">
        <input type="text" name="search_patient" placeholder="Search by patient name" value="<?php echo htmlspecialchars($search_patient); ?>" style="padding: 6px; border-radius: 4px; border: 1px solid #ccc;">
        <button type="submit" class="btn" style="padding: 6px 16px; background: #2a5298; color: #fff; border: none; border-radius: 4px; cursor: pointer;">Search</button>
        <?php if ($search_patient !== ''): ?>
            <a href="appointments.php" style="margin-left: 8px; color: #e74c3c; text-decoration: underline;">Clear</a>
        <?php endif; ?>
    </form>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Patient</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $appointment): ?>
            <tr>
                <form method="POST" action="">
                <td><input type="date" name="appointment_date" value="<?php echo htmlspecialchars($appointment['appointment_date']); ?>" required></td>
                <td><input type="time" name="appointment_time" value="<?php echo htmlspecialchars($appointment['appointment_time']); ?>" required></td>
                <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
                <td><input type="text" name="reason" value="<?php echo htmlspecialchars($appointment['reason']); ?>" required></td>
                <td>
                    <select name="status">
                        <option value="Scheduled" <?php if ($appointment['status'] == 'Scheduled') echo 'selected'; ?>>Scheduled</option>
                        <option value="Completed" <?php if ($appointment['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                        <option value="Cancelled" <?php if ($appointment['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                    </select>
                </td>
                <td><?php echo date('M d, Y', strtotime($appointment['created_at'])); ?></td>
                <td>
                    <input type="hidden" name="update_id" value="<?php echo $appointment['id']; ?>">
                    <button type="submit" style="margin-bottom: 5px;">Update</button>
                </form>
                <form method="GET" action="" onsubmit="return confirm('Are you sure you want to delete this appointment?');" style="display:inline;">
                    <input type="hidden" name="delete_id" value="<?php echo $appointment['id']; ?>">
                    <button type="submit" style="background: #e74c3c; color: #fff;">Delete</button>
                </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>