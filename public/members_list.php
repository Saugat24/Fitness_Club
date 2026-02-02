<?php
// Page setup and authentication
$page_title = 'Members List';
require_once '../includes/header.php';
require_login();

// Fetch all members sorted by creation date
$stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC");
$members = $stmt->fetchAll();
?>

<div class="container">
    <h1 class="page-title">Members Management</h1>

    <?php if (is_admin()): ?>
        <div class="mb-20">
            <a href="members_add.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> Add New Member</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Membership Type</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                        <?php if (is_admin()): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($members) > 0): ?>
                        <?php foreach ($members as $member): ?>
                            <tr>
                                <td>
                                    <?php echo $member['id']; ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($member['email']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($member['phone']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($member['membership_type']); ?>
                                </td>
                                <td>
                                    <?php echo format_date($member['membership_expiry']); ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo get_status_class($member['status']); ?>">
                                        <?php echo $member['status']; ?>
                                    </span>
                                </td>
                                <?php if (is_admin()): ?>
                                    <td>
                                        <a href="members_view.php?id=<?php echo $member['id']; ?>" class="btn btn-small btn-primary" title="View"><i class="fas fa-eye"></i></a>
                                        <a href="members_edit.php?id=<?php echo $member['id']; ?>" class="btn btn-small btn-secondary" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="members_delete.php?id=<?php echo $member['id']; ?>" class="btn btn-small btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this member?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-data">No members found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


