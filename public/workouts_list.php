<?php
// Page setup and authentication
$page_title = 'Workout Plans';
require_once '../includes/header.php';
require_login();

// Fetch workout plans based on user role
// Clients see only their own plans, admins see all
if (is_client()) {
    // Client: fetch only their workout plans
    $stmt = $pdo->prepare("
        SELECT wp.*, m.first_name as member_first, m.last_name as member_last,
               t.first_name as trainer_first, t.last_name as trainer_last
        FROM workout_plans wp
        JOIN members m ON wp.member_id = m.id
        JOIN trainers t ON wp.trainer_id = t.id
        WHERE wp.member_id = ?
        ORDER BY wp.start_date DESC
    ");
    $stmt->execute([get_member_id()]);
} else {
    // Admin: fetch all workout plans
    $stmt = $pdo->query("
        SELECT wp.*, m.first_name as member_first, m.last_name as member_last,
               t.first_name as trainer_first, t.last_name as trainer_last
        FROM workout_plans wp
        JOIN members m ON wp.member_id = m.id
        JOIN trainers t ON wp.trainer_id = t.id
        ORDER BY wp.start_date DESC
    ");
}
$workouts = $stmt->fetchAll();
?>

<div class="container">
    <h1 class="page-title">Workout Plans</h1>

    <?php if (is_admin()): ?>
        <!-- Create new workout plan button (admin only) -->
        <div class="mb-20">
            <a href="workouts_add.php" class="btn btn-primary"><i class="fas fa-dumbbell"></i> Create Workout Plan</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <!-- Workouts table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Trainer</th>
                        <th>Plan Name</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <?php if (is_admin()): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($workouts) > 0): ?>
                        <!-- Loop through each workout record -->
                        <?php foreach ($workouts as $workout): ?>
                            <tr>
                                <td>
                                    <?php echo $workout['id']; ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($workout['member_first'] . ' ' . $workout['member_last']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($workout['trainer_first'] . ' ' . $workout['trainer_last']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($workout['plan_name']); ?>
                                </td>
                                <td class="description-col">
                                    <?php echo sanitize_input(substr($workout['description'], 0, 50)) . '...'; ?>
                                </td>
                                <td>
                                    <?php echo format_date($workout['start_date']); ?>
                                </td>
                                <td>
                                    <?php echo format_date($workout['end_date']); ?>
                                </td>
                                <?php if (is_admin()): ?>
                                    <!-- Admin action buttons (edit and delete) -->
                                    <td>
                                        <a href="workouts_edit.php?id=<?php echo $workout['id']; ?>" class="btn btn-small btn-secondary" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="workouts_delete.php?id=<?php echo $workout['id']; ?>" class="btn btn-small btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this workout plan?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty state message -->
                        <tr>
                            <td colspan="8" class="no-data">No workout plans found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


