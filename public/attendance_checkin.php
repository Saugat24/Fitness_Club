<?php
// Page setup and admin authentication
$page_title = 'Record Attendance';
require_once '../includes/header.php';
require_admin();

// Initialize message variables
$success = '';
$error = '';

// Fetch all active members for dropdown selection
$members = $pdo->query("SELECT id, first_name, last_name, email FROM members WHERE status = 'Active' ORDER BY first_name")->fetchAll();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $member_id = intval($_POST['member_id'] ?? 0);
    $check_in_time = $_POST['check_in_time'] ?? '';
    $check_out_time = $_POST['check_out_time'] ?? '';
    $date = $_POST['date'] ?? '';

    // Validate all required fields
    if (empty($member_id) || empty($check_in_time) || empty($date)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Insert attendance record into database
        try {
            // Combine date and time into datetime format
            $check_in_datetime = $date . ' ' . $check_in_time;
            $check_out_datetime = (!empty($check_out_time)) ? $date . ' ' . $check_out_time : null;

            $stmt = $pdo->prepare("
                INSERT INTO attendance (member_id, check_in_time, check_out_time, date)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$member_id, $check_in_datetime, $check_out_datetime, $date]);
            $success = 'Attendance recorded successfully!';
            $_POST = array();
        } catch (PDOException $e) {
            // Capture database errors
            $error = 'Error recording attendance: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <h1 class="page-title">Record Attendance</h1>

    <?php if ($success): ?>
        <div class="alert alert-success">
            <?php echo sanitize_input($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?php echo sanitize_input($error); ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="" class="validate-form" id="attendanceForm">
            <div class="form-group">
                <label for="member_id">Member <span class="required">*</span></label>
                <select id="member_id" name="member_id" class="form-control" required>
                    <option value="">Select Member</option>
                    <?php foreach ($members as $member): ?>
                        <option value="<?php echo $member['id']; ?>" <?php echo (($_POST['member_id'] ?? '') == $member['id']) ? 'selected' : ''; ?>>
                            <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']) . ' - ' . sanitize_input($member['email']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="date">Date <span class="required">*</span></label>
                <input type="date" id="date" name="date" class="form-control" required
                    value="<?php echo $_POST['date'] ?? date('Y-m-d'); ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="check_in_time">Check In Time <span class="required">*</span></label>
                    <input type="time" id="check_in_time" name="check_in_time" class="form-control" required
                        value="<?php echo $_POST['check_in_time'] ?? date('H:i'); ?>">
                </div>
                <div class="form-group">
                    <label for="check_out_time">Check Out Time (Optional)</label>
                    <input type="time" id="check_out_time" name="check_out_time" class="form-control"
                        value="<?php echo $_POST['check_out_time'] ?? ''; ?>">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Record Attendance</button>
                <a href="attendance_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>