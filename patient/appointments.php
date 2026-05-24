<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['patient']);

$conn = getDBConnection();
$patient_id = $_SESSION['patient_id'];

// Get patient's appointments
$stmt = $conn->prepare("
    SELECT a.*, d.full_name as doctor_name, d.specialization 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    WHERE a.patient_id = ? 
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$stmt->execute([$patient_id]);
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-calendar-alt"></i> My Appointments</h1>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Time</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Reason</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($appointments) > 0): ?>
                <?php foreach ($appointments as $appointment): ?>
                <tr>
                    <td><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?></td>
                    <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?></td>
                    <td>Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['specialization']); ?></td>
                    <td><?php echo htmlspecialchars($appointment['reason']); ?></td>
                    <td class="status-<?php echo strtolower($appointment['status']); ?>">
                        <?php echo $appointment['status']; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">No appointments found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3><i class="fas fa-info-circle"></i> Appointment Information</h3>
    <ul>
        <li><strong>Scheduled:</strong> Your appointment is confirmed</li>
        <li><strong>Completed:</strong> The appointment has taken place</li>
        <li><strong>Cancelled:</strong> The appointment was cancelled</li>
        <li>Contact the clinic if you need to reschedule</li>
        <li>Arrive 15 minutes before your scheduled time</li>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>