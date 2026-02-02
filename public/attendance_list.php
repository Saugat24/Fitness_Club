<?php
// Page setup and authentication
$page_title = 'Attendance Records';
require_once '../includes/header.php';
require_login();

// Fetch attendance records based on user role
// Clients see only their records, admins see all (limited to last 100)
if (is_client()) {
    // Client: fetch only their attendance records
    $stmt = $pdo->prepare("
        SELECT a.*, m.first_name, m.last_name
        FROM attendance a
        JOIN members m ON a.member_id = m.id
        WHERE a.member_id = ?
        ORDER BY a.date DESC, a.check_in_time DESC
    ");
    $stmt->execute([get_member_id()]);
} else {
    // Admin: fetch all attendance records (limited to 100)
    $stmt = $pdo->query("
        SELECT a.*, m.first_name, m.last_name
        FROM attendance a
        JOIN members m ON a.member_id = m.id
        ORDER BY a.date DESC, a.check_in_time DESC
        LIMIT 100
    ");
}
$attendance_records = $stmt->fetchAll();
?>

<div class="container">
    <h1 class="page-title">Attendance Records</h1>

    <?php if (is_admin()): ?>
        <!-- Record attendance button (admin only) -->
        <div class="mb-20">
            <a href="attendance_checkin.php" class="btn btn-primary"><i class="fas fa-clipboard-check"></i> Record Attendance</a>
        </div>
    <?php endif; ?>

    <div class="card">
        <!-- Attendance table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Member</th>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($attendance_records) > 0): ?>
                        <!-- Loop through each attendance record -->
                        <?php foreach ($attendance_records as $record):
                            // Calculate session duration if check-out time exists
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
                                    <?php echo $record['id']; ?>
                                </td>
                                <td>
                                    <?php echo sanitize_input($record['first_name'] . ' ' . $record['last_name']); ?>
                                </td>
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
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Empty state message -->
                        <tr>
                            <td colspan="6" class="no-data">No attendance records found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>