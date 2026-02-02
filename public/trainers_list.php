<?php
// Page setup and authentication
$page_title = 'Trainers List';
require_once '../includes/header.php';
require_login();

// Fetch all trainers sorted by creation date
$stmt = $pdo->query("SELECT * FROM trainers ORDER BY created_at DESC");
$trainers = $stmt->fetchAll();
?>

<div class="container">
    <h1 class="page-title">Trainers Management</h1>

    <?php if (is_admin()): ?>
        <!-- Add new trainer button (admin only) -->
        <div class="mb-20">
            <a href="trainers_add.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add New Trainer</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <!-- Trainers table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Specialization</th>
                        <th>Experience</th>
                        <th>Status</th>
                        <?php if (is_admin()): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($trainers) > 0): ?>
                        <!-- Loop through each trainer record -->
                        <?php foreach ($trainers as $trainer): ?>
                            <tr>
                                <td>
                                    <?php echo $trainer['id']; ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($trainer['first_name'] . ' ' . $trainer['last_name']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($trainer['email']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($trainer['phone']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($trainer['specialization']); ?>
                                </td>
                                <td>
                                    <?php echo $trainer['experience_years']; ?> years
                                </td>
                                <td>
                                    <span class="status-badge <?php echo get_status_class($trainer['status']); ?>">
                                        <?php echo $trainer['status']; ?>
                                    </span>
                                </td>
                                <?php if (is_admin()): ?>
                                    <!-- Admin action buttons (edit and delete) -->
                                    <td>
                                        <a href="trainers_edit.php?id=<?php echo $trainer['id']; ?>" class="btn btn-small btn-secondary" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="trainers_delete.php?id=<?php echo $trainer['id']; ?>" class="btn btn-small btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this trainer?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty state message -->
                        <tr>
                            <td colspan="8" class="no-data">No trainers found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


