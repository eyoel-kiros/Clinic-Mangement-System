<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['doctor']);

$conn = getDBConnection();
$doctor_id = $_SESSION['doctor_id'];

// Handle form submission for new comment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $conn->prepare("
            INSERT INTO doctor_comments (patient_id, doctor_id, comment) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([
            $_POST['patient_id'],
            $doctor_id,
            $_POST['comment']
        ]);
        
        $_SESSION['success'] = "Comment added successfully!";
    } catch(PDOException $e) {
        $_SESSION['error'] = "Error adding comment: " . $e->getMessage();
    }
}

// Get all patients
$stmt = $conn->prepare("SELECT id, full_name FROM patients ORDER BY full_name");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get doctor's comments
$stmt = $conn->prepare("
    SELECT c.*, p.full_name as patient_name 
    FROM doctor_comments c 
    JOIN patients p ON c.patient_id = p.id 
    WHERE c.doctor_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$doctor_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-comment-medical"></i> Patient Comments/Notes</h1>
</div>

<div class="card-grid">
    <div class="card">
        <h3><i class="fas fa-sticky-note"></i> Add New Comment</h3>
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
                <label for="comment">Comment/Notes *</label>
                <textarea id="comment" name="comment" class="form-control" rows="6" required 
                          placeholder="Enter your notes about the patient..."></textarea>
            </div>
            
            <button type="submit" class="btn">Save Comment</button>
        </form>
    </div>
    
    <div class="card">
        <h3><i class="fas fa-info-circle"></i> About Patient Notes</h3>
        <p>Use this section to record:</p>
        <ul>
            <li>Clinical observations</li>
            <li>Treatment progress</li>
            <li>Patient responses</li>
            <li>Follow-up requirements</li>
            <li>Special considerations</li>
        </ul>
        <p><strong>Note:</strong> Patients can view these comments in their portal.</p>
    </div>
</div>

<div class="table-container">
    <h2>Previous Comments</h2>
    <?php if (count($comments) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Patient</th>
                <th>Comment/Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $comment): ?>
            <tr>
                <td><?php echo date('M d, Y h:i A', strtotime($comment['created_at'])); ?></td>
                <td><?php echo htmlspecialchars($comment['patient_name']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p>No comments have been added yet.</p>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>