<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['patient']);

$conn = getDBConnection();
$patient_id = $_SESSION['patient_id'];

// Get patient's prescriptions
$stmt = $conn->prepare("
    SELECT p.*, d.full_name as doctor_name, d.specialization 
    FROM prescriptions p 
    JOIN doctors d ON p.doctor_id = d.id 
    WHERE p.patient_id = ? 
    ORDER BY p.prescribed_date DESC
");
$stmt->execute([$patient_id]);
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-prescription-bottle-alt"></i> My Prescriptions</h1>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Doctor</th>
                <th>Specialization</th>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Instructions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($prescriptions) > 0): ?>
                <?php foreach ($prescriptions as $prescription): ?>
                <tr>
                    <td><?php echo date('M d, Y', strtotime($prescription['prescribed_date'])); ?></td>
                    <td>Dr. <?php echo htmlspecialchars($prescription['doctor_name']); ?></td>
                    <td><?php echo htmlspecialchars($prescription['specialization']); ?></td>
                    <td><?php echo htmlspecialchars($prescription['medication']); ?></td>
                    <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($prescription['instructions'])); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center;">No prescriptions found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h3><i class="fas fa-exclamation-triangle"></i> Important Notes</h3>
    <ul>
        <li>Always take medications as prescribed by your doctor</li>
        <li>Do not share your medications with others</li>
        <li>Store medications properly as per instructions</li>
        <li>Contact your doctor if you experience side effects</li>
        <li>Do not stop medication without consulting your doctor</li>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>