<?php
require_once '../includes/auth.php';
require_once '../includes/config.php';
checkAuth(['patient']);

$conn = getDBConnection();
$patient_id = $_SESSION['patient_id'];

// Get doctor's comments about patient
$stmt = $conn->prepare("
    SELECT c.*, d.full_name as doctor_name, d.specialization 
    FROM doctor_comments c 
    JOIN doctors d ON c.doctor_id = d.id 
    WHERE c.patient_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$patient_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include '../includes/header.php'; ?>

<div class="dashboard-header">
    <h1><i class="fas fa-file-medical"></i> Doctor Notes About Me</h1>
</div>

<?php if (count($comments) > 0): ?>
    <?php foreach ($comments as $comment): ?>
    <div class="card" style="margin-bottom: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <h3 style="margin: 0;">
                <i class="fas fa-user-md"></i> Dr. <?php echo htmlspecialchars($comment['doctor_name']); ?>
                <small style="font-size: 14px; color: #666;">(<?php echo htmlspecialchars($comment['specialization']); ?>)</small>
            </h3>
            <span style="color: #888; font-size: 14px;">
                <?php echo date('M d, Y h:i A', strtotime($comment['created_at'])); ?>
            </span>
        </div>
        <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #2a5298;">
            <?php echo nl2br(htmlspecialchars($comment['comment'])); ?>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
<div class="card">
    <h3><i class="fas fa-info-circle"></i> No Notes Available</h3>
    <p>Your doctors haven't added any notes about you yet.</p>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>