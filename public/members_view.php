<?php
// Page setup and authentication
$page_title = 'View Member';
require_once '../includes/header.php';
require_login();

// Get member ID from URL parameter
$member_id = $_GET['id'] ?? 0;

// For clients, only allow viewing their own profile
if (is_client() && $member_id != get_member_id()) {
    redirect('members_list.php');
}

// Fetch member data
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch();

// Redirect if member not found
if (!$member) {
    redirect('members_list.php');
}
?>

<div class="container">
    <h1 class="page-title">Member Details</h1>

    <div class="card">
        <div class="profile-header">
            <div class="profile-picture-container">
                <?php if ($member['profile_picture']): ?>
                    <img src="../uploads/profile_pictures/<?php echo sanitize_input($member['profile_picture']); ?>" 
                         alt="Profile Picture" class="profile-picture">
                <?php else: ?>
                    <div class="profile-picture-placeholder">
                        <i class="fas fa-user"></i>
                    </div>
                <?php endif; ?>
                <?php if (is_admin()): ?>
                    <a href="profile_picture_upload.php?id=<?php echo $member['id']; ?>" class="btn btn-small btn-primary upload-picture-btn">
                        <i class="fas fa-camera"></i> Upload Picture
                    </a>
                <?php endif; ?>
            </div>
            <div class="profile-info">
                <h2><?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?></h2>
                <p><i class="fas fa-envelope"></i> <?php echo sanitize_input($member['email']); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo sanitize_input($member['phone']); ?></p>
            </div>
        </div>

        <h3>Personal Information</h3>
        <div class="form-row">
            <div>
                <p><strong>Name:</strong>
                    <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?>
                </p>
                <p><strong>Email:</strong>
                    <?php echo sanitize_input($member['email']); ?>
                </p>
                <p><strong>Phone:</strong>
                    <?php echo sanitize_input($member['phone']); ?>
                </p>
                <p><strong>Date of Birth:</strong>
                    <?php echo format_date($member['date_of_birth']); ?> (Age:
                    <?php echo calculate_age($member['date_of_birth']); ?>)
                </p>
            </div>
            <div>
                <p><strong>Gender:</strong>
                    <?php echo sanitize_input($member['gender']); ?>
                </p>
                <p><strong>Address:</strong>
                    <?php echo sanitize_input($member['address']); ?>
                </p>
                <p><strong>Join Date:</strong>
                    <?php echo format_date($member['join_date']); ?>
                </p>
            </div>
        </div>

        <h3 class="mt-20">Membership Information</h3>
        <div class="form-row">
            <div>
                <p><strong>Membership Type:</strong>
                    <?php echo sanitize_input($member['membership_type']); ?>
                </p>
                <p><strong>Start Date:</strong>
                    <?php echo format_date($member['membership_start']); ?>
                </p>
            </div>
            <div>
                <p><strong>Expiry Date:</strong>
                    <?php echo format_date($member['membership_expiry']); ?>
                </p>
                <p><strong>Status:</strong> <span
                        class="status-badge <?php echo get_status_class($member['status']); ?>">
                        <?php echo $member['status']; ?>
                    </span></p>
            </div>
        </div>

        <?php if (is_admin()): ?>
            <div class="btn-group mt-20">
                <a href="members_edit.php?id=<?php echo $member['id']; ?>" class="btn btn-primary"><i class="fas fa-edit"></i> Edit Member</a>
                <a href="members_list.php" class="btn btn-cancel"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Workout Plans -->
    <div class="card mt-20">
        <h3>Workout Plans</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Trainer</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT wp.*, t.first_name, t.last_name 
                        FROM workout_plans wp
                        JOIN trainers t ON wp.trainer_id = t.id
                        WHERE wp.member_id = ?
                        ORDER BY wp.start_date DESC
                    ");
                    $stmt->execute([$member_id]);
                    $workouts = $stmt->fetchAll();

                    if (count($workouts) > 0):
                        foreach ($workouts as $workout):
                            ?>
                            <tr>
                                <td>
                                    <?php echo sanitize_input($workout['plan_name']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($workout['first_name'] . ' ' . $workout['last_name']); ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($workout['description']); ?>
                                </td>
                                <td>
                                    <?php echo format_date($workout['start_date']); ?>
                                </td>
                                <td>
                                    <?php echo format_date($workout['end_date']); ?>
                                </td>
                            </tr>
                            <?php
                        endforeach;
                    else:
                        ?>
                        <tr>
                            <td colspan="5" class="no-data">No workout plans assigned.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Attendance History -->
    <div class="card mt-20">
        <h3>Attendance History</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->prepare("
                        SELECT * FROM attendance 
                        WHERE member_id = ? 
                        ORDER BY date DESC 
                        LIMIT 20
                    ");
                    $stmt->execute([$member_id]);
                    $attendance = $stmt->fetchAll();

                    if (count($attendance) > 0):
                        foreach ($attendance as $record):
                            $duration = '';
                            if ($record['check_out_time']) {
                                $check_in = new DateTime($record['check_in_time']);
                                $check_out = new DateTime($record['check_out_time']);
                                $diff = $check_in->diff($check_out);
                                $duration = $diff->h . 'h ' . $diff->i . 'm';
                            }
                            ?>
                            <tr>
                                <td>
                                    <?php echo format_date($record['date']); ?>
                                </td>
                                <td>
                                    <?php echo date('h:i A', strtotime($record['check_in_time'])); ?>
                                </td>
                                <td>
                                    <?php echo $record['check_out_time'] ? date('h:i A', strtotime($record['check_out_time'])) : '-'; ?>
                                </td>
                                <td>
                                    <?php echo $duration ?: '-'; ?>
                                </td>
                            </tr>
                            <?php
                        endforeach;
                    else:
                        ?>
                        <tr>
                            <td colspan="4" class="no-data">No attendance records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>