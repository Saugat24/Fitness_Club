<?php
// Include required files and authentication
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';
require_admin();

// Get trainer ID from URL parameter
$trainer_id = $_GET['id'] ?? 0;

// Process delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Delete trainer using prepared statement
        $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
        $stmt->execute([$trainer_id]);
        redirect('trainers_list.php');
    } catch (PDOException $e) {
        die('Error deleting trainer: ' . $e->getMessage());
    }
} else {
    // Show confirmation page with trainer data
    $stmt = $pdo->prepare("SELECT * FROM trainers WHERE id = ?");
    $stmt->execute([$trainer_id]);
    $trainer = $stmt->fetch();

    // Redirect if trainer not found
    if (!$trainer) {
        redirect('trainers_list.php');
    }
}

$page_title = 'Delete Trainer';
require_once '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Delete Trainer</h1>

    <div class="card">
        <div class="alert alert-error">
            <strong>Warning:</strong> You are about to delete the following trainer. This action cannot be undone.
        </div>

        <h3>Trainer Information</h3>
        <p><strong>Name:</strong>
            <?php echo sanitize_input($trainer['first_name'] . ' ' . $trainer['last_name']); ?>
        </p>
        <p><strong>Email:</strong>
            <?php echo sanitize_input($trainer['email']); ?>
        </p>
        <p><strong>Specialization:</strong>
            <?php echo sanitize_input($trainer['specialization']); ?>
        </p>

        <form method="POST" action="">
            <div class="btn-group mt-20">
                <button type="submit" class="btn">Confirm Delete</button>
                <a href="trainers_list.php" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>