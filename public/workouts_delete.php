<?php
// Include required files and authentication
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';
require_admin();

// Get workout ID from URL parameter
$workout_id = $_GET['id'] ?? 0;

// Process delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Delete workout plan using prepared statement
        $stmt = $pdo->prepare("DELETE FROM workout_plans WHERE id = ?");
        $stmt->execute([$workout_id]);
        redirect('workouts_list.php');
    } catch (PDOException $e) {
        die('Error deleting workout plan: ' . $e->getMessage());
    }
} else {
    // Show confirmation page with workout and member data
    $stmt = $pdo->prepare("
        SELECT wp.*, m.first_name as member_first, m.last_name as member_last
        FROM workout_plans wp
        JOIN members m ON wp.member_id = m.id
        WHERE wp.id = ?
    ");
    $stmt->execute([$workout_id]);
    $workout = $stmt->fetch();

    // Redirect if workout not found
    if (!$workout) {
        redirect('workouts_list.php');
    }
}

$page_title = 'Delete Workout Plan';
require_once '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Delete Workout Plan</h1>

    <div class="card">
        <div class="alert alert-error">
            <strong>Warning:</strong> You are about to delete the following workout plan. This action cannot be undone.
        </div>

        <h3>Workout Plan Information</h3>
        <p><strong>Plan Name:</strong>
            <?php echo sanitize_input($workout['plan_name']); ?>
        </p>
        <p><strong>Member:</strong>
            <?php echo sanitize_input($workout['member_first'] . ' ' . $workout['member_last']); ?>
        </p>
        <p><strong>Duration:</strong>
            <?php echo format_date($workout['start_date']) . ' to ' . format_date($workout['end_date']); ?>
        </p>

        <form method="POST" action="">
            <div class="btn-group mt-20">
                <button type="submit" class="btn">Confirm Delete</button>
                <a href="workouts_list.php" class="btn">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


