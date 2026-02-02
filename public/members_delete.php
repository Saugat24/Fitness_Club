<?php
// Include required files and authentication
require_once '../includes/auth.php';
require_once '../config/db.php';
require_once '../includes/functions.php';
require_admin();

// Get member ID from URL parameter
$member_id = $_GET['id'] ?? 0;

// Process delete confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('Invalid request.');
    }
    try {
        // Delete member (cascade will delete related records)
        $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute([$member_id]);

        redirect('members_list.php');
    } catch (PDOException $e) {
        die('Error deleting member: ' . $e->getMessage());
    }
} else {
    // Show confirmation page with member data
    $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
    $stmt->execute([$member_id]);
    $member = $stmt->fetch();

    // Redirect if member not found
    if (!$member) {
        redirect('members_list.php');
    }
}

$page_title = 'Delete Member';
require_once '../includes/header.php';
?>

<div class="container">
    <h1 class="page-title">Delete Member</h1>

    <div class="card">
        <div class="alert alert-error">
            <strong>Warning:</strong> You are about to delete the following member. This action cannot be undone.
        </div>

        <h3>Member Information</h3>
        <p><strong>Name:</strong>
            <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?>
        </p>
        <p><strong>Email:</strong>
            <?php echo sanitize_input($member['email']); ?>
        </p>
        <p><strong>Membership Type:</strong>
            <?php echo sanitize_input($member['membership_type']); ?>
        </p>

        <form method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="btn-group mt-20">
                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Confirm Delete</button>
                <a href="members_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>