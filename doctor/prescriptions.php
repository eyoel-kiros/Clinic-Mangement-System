<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['doctor']);

$conn = getDBConnection();
$doctor_id = $_SESSION['doctor_id'];

// Handle form submission for new prescription
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO prescriptions (patient_id, doctor_id, medication, dosage, instructions, prescribed_date) 
            VALUES (?, ?, ?, ?, ?, CURDATE())
        ");
        $stmt->execute([
            $_POST['patient_id'],
            $doctor_id,
            $_POST['medication'],
            $_POST['dosage'],
            $_POST['instructions']
        ]);
        
        $_SESSION['success'] = "Prescription created successfully!";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error creating prescription: " . $e->getMessage();
    }
}

// Get all patients
$stmt = $conn->prepare("SELECT id, full_name FROM patients ORDER BY full_name");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get doctor's prescriptions
$stmt = $conn->prepare("
    SELECT p.*, pt.full_name as patient_name 
    FROM prescriptions p 
    JOIN patients pt ON p.patient_id = pt.id 
    WHERE p.doctor_id = ? 
    ORDER BY p.prescribed_date DESC
");
$stmt->execute([$doctor_id]);
$prescriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-prescription"></i> Manage Prescriptions</h1>
</div>

<div class="card-grid">
    <div class="card">
        <h3><i class="fas fa-file-prescription"></i> Write New Prescription</h3>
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
                <label for="medication">Medication *</label>
                <input type="text" id="medication" name="medication" class="form-control" required 
                       placeholder="Enter medication name">
            </div>
            
            <div class="form-group">
                <label for="dosage">Dosage *</label>
                <input type="text" id="dosage" name="dosage" class="form-control" required 
                       placeholder="e.g., 500mg twice daily">
            </div>
            
            <div class="form-group">
                <label for="instructions">Instructions *</label>
                <textarea id="instructions" name="instructions" class="form-control" rows="4" required 
                          placeholder="Enter detailed instructions for the patient"></textarea>
            </div>
            
            <button type="submit" class="btn">Save Prescription</button>
        </form>
    </div>
    
    <div class="card">
        <h3><i class="fas fa-lightbulb"></i> Prescription Guidelines</h3>
        <ul>
            <li>Select the correct patient from the list</li>
            <li>Enter the exact medication name</li>
            <li>Specify clear dosage instructions</li>
            <li>Include all necessary precautions</li>
            <li>Double-check for allergies and interactions</li>
            <li>Patients will have access to their prescriptions</li>
        </ul>
    </div>
</div>

<div class="table-container">
    <h2>Recent Prescriptions</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Patient</th>
                <th>Medication</th>
                <th>Dosage</th>
                <th>Instructions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prescriptions as $prescription): ?>
            <tr>
                <td><?php echo date('M d, Y', strtotime($prescription['prescribed_date'])); ?></td>
                <td><?php echo htmlspecialchars($prescription['patient_name']); ?></td>
                <td><?php echo htmlspecialchars($prescription['medication']); ?></td>
                <td><?php echo htmlspecialchars($prescription['dosage']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($prescription['instructions'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>