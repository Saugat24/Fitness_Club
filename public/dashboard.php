<?php
// Page setup and authentication
$page_title = 'Dashboard';
require_once '../includes/header.php';
require_login();

// Fetch statistics for admin dashboard
if (is_admin()) {
    // Get count statistics from database
    $total_members = $pdo->query("SELECT COUNT(*) FROM members")->fetchColumn();
    $active_members = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'")->fetchColumn();
    $total_trainers = $pdo->query("SELECT COUNT(*) FROM trainers WHERE status = 'Active'")->fetchColumn();
    $today_attendance = $pdo->query("SELECT COUNT(*) FROM attendance WHERE date = CURDATE()")->fetchColumn();
}
?>

<div class="container">
    <h1 class="page-title">Dashboard</h1>

    <?php if (is_admin()): ?>
        <!-- Admin Dashboard -->
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                <div class="stat-content">
                    <p class="stat-number"><?php echo $total_members; ?></p>
                    <h3>Total Members</h3>
                </div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
                <div class="stat-content">
                    <p class="stat-number"><?php echo $active_members; ?></p>
                    <h3>Active Members</h3>
                </div>
            </div>
            <div class="stat-card teal">
                <div class="stat-icon teal"><i class="fas fa-user-tie"></i></div>
                <div class="stat-content">
                    <p class="stat-number"><?php echo $total_trainers; ?></p>
                    <h3>Active Trainers</h3>
                </div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon orange"><i class="fas fa-calendar-check"></i></div>
                <div class="stat-content">
                    <p class="stat-number"><?php echo $today_attendance; ?></p>
                    <h3>Today's Attendance</h3>
                </div>
            </div>
        </div>

        <div class="section-title">Quick Actions</div>
        <div class="action-grid">
            <a href="members_add.php" class="action-card blue">
                <div class="action-icon"><i class="fas fa-user-plus"></i></div>
                <h3>Add Member</h3>
                <p>Register new gym member</p>
            </a>
            <a href="trainers_add.php" class="action-card teal">
                <div class="action-icon"><i class="fas fa-user-tie"></i></div>
                <h3>Add Trainer</h3>
                <p>Register new trainer</p>
            </a>
            <a href="workouts_add.php" class="action-card green">
                <div class="action-icon"><i class="fas fa-dumbbell"></i></div>
                <h3>Create Plan</h3>
                <p>Design workout plan</p>
            </a>
            <a href="attendance_checkin.php" class="action-card orange">
                <div class="action-icon"><i class="fas fa-calendar-check"></i></div>
                <h3>Record Attendance</h3>
                <p>Track member visits</p>
            </a>
        </div>

        <!-- Recent Members -->
        <div class="section-title">Recent Members</div>
        <div class="card table-card">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Membership Type</th>
                            <th>Status</th>
                            <th>Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM members ORDER BY created_at DESC LIMIT 5");
                        while ($member = $stmt->fetch()):
                            ?>
                            <tr>
                                <td><?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?></td>
                                <td><?php echo sanitize_input($member['email']); ?></td>
                                <td><?php echo sanitize_input($member['membership_type']); ?></td>
                                <td><span
                                        class="status-badge <?php echo get_status_class($member['status']); ?>"><?php echo $member['status']; ?></span>
                                </td>
                                <td><?php echo format_date($member['membership_expiry']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php else: ?>
        <!-- Client Dashboard -->
        <?php
        $member_id = get_member_id();
        $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
        $stmt->execute([$member_id]);
        $member = $stmt->fetch();

        if ($member):
            ?>
            <div class="client-info-card">
                <div class="client-header">
                    <div class="client-avatar">
                        <?php if ($member['profile_picture']): ?>
                            <img src="../uploads/profile_pictures/<?php echo sanitize_input($member['profile_picture']); ?>" 
                                 alt="Profile Picture" class="dashboard-profile-picture">
                        <?php else: ?>
                            <i class="fas fa-user-circle dashboard-profile-icon"></i>
                        <?php endif; ?>
                    </div>
                    <div class="client-details">
                        <h2><?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?></h2>
                        <p class="client-email"><i class="fas fa-envelope"></i> <?php echo sanitize_input($member['email']); ?></p>
                        <p class="client-phone"><i class="fas fa-phone"></i> <?php echo sanitize_input($member['phone']); ?></p>
                    </div>
                </div>
                <div class="membership-info">
                    <div class="info-item">
                        <span class="info-label">Membership Type</span>
                        <span class="membership-badge <?php echo strtolower($member['membership_type']); ?>">
                            <?php echo sanitize_input($member['membership_type']); ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <span class="status-badge <?php echo get_status_class($member['status']); ?>">
                            <?php echo $member['status']; ?>
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Expiry Date</span>
                        <span class="info-value"><?php echo format_date($member['membership_expiry']); ?></span>
                    </div>
                </div>
            </div>

            <!-- My Workout Plans -->
            <div class="section-title"><i class="fas fa-dumbbell"></i> My Workout Plans</div>
            <div class="card table-card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Plan Name</th>
                                <th>Trainer</th>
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
                                        <td><strong><?php echo sanitize_input($workout['plan_name']); ?></strong></td>
                                        <td><?php echo sanitize_input($workout['first_name'] . ' ' . $workout['last_name']); ?></td>
                                        <td><?php echo format_date($workout['start_date']); ?></td>
                                        <td><?php echo format_date($workout['end_date']); ?></td>
                                    </tr>
                                    <?php
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="4" class="no-data"><i class="fas fa-info-circle"></i> No workout plans assigned yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- My Recent Attendance -->
            <div class="section-title"><i class="fas fa-calendar-check"></i> Recent Attendance</div>
            <div class="card table-card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->prepare("
                            SELECT * FROM attendance 
                            WHERE member_id = ? 
                            ORDER BY date DESC 
                            LIMIT 10
                        ");
                            $stmt->execute([$member_id]);
                            $attendance = $stmt->fetchAll();

                            if (count($attendance) > 0):
                                foreach ($attendance as $record):
                                    ?>
                                    <tr>
                                        <td><strong><?php echo format_date($record['date']); ?></strong></td>
                                        <td><span class="time-badge"><i class="fas fa-sign-in-alt"></i> <?php echo date('h:i A', strtotime($record['check_in_time'])); ?></span></td>
                                        <td><?php echo $record['check_out_time'] ? '<span class="time-badge"><i class="fas fa-sign-out-alt"></i> ' . date('h:i A', strtotime($record['check_out_time'])) . '</span>' : '<span class="text-muted">-</span>'; ?>
                                        </td>
                                    </tr>
                                    <?php
                                endforeach;
                            else:
                                ?>
                                <tr>
                                    <td colspan="3" class="no-data"><i class="fas fa-info-circle"></i> No attendance records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>