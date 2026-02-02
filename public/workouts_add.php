<?php
// Page setup and admin authentication
$page_title = 'Create Workout Plan';
require_once '../includes/header.php';
require_admin();

// Initialize message variables
$success = '';
$error = '';

// Fetch active members and trainers for dropdown selections
$members = $pdo->query("SELECT id, first_name, last_name FROM members WHERE status = 'Active' ORDER BY first_name")->fetchAll();
$trainers = $pdo->query("SELECT id, first_name, last_name FROM trainers WHERE status = 'Active' ORDER BY first_name")->fetchAll();

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $member_id = intval($_POST['member_id'] ?? 0);
    $trainer_id = intval($_POST['trainer_id'] ?? 0);
    $plan_name = trim($_POST['plan_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    // Validate all required fields
    if (empty($member_id) || empty($trainer_id) || empty($plan_name) || empty($start_date) || empty($end_date)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Insert workout plan into database
        try {
            $stmt = $pdo->prepare("
                INSERT INTO workout_plans (member_id, trainer_id, plan_name, description, start_date, end_date)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$member_id, $trainer_id, $plan_name, $description, $start_date, $end_date]);
            $success = 'Workout plan created successfully!';
            $_POST = array();
        } catch (PDOException $e) {
            $error = 'Error creating workout plan: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <h1 class="page-title">Create Workout Plan</h1>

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
        <form method="POST" action="" class="validate-form" id="workoutForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="member_id">Member <span class="required">*</span></label>
                    <select id="member_id" name="member_id" class="form-control" required>
                        <option value="">Select Member</option>
                        <?php foreach ($members as $member): ?>
                            <option value="<?php echo $member['id']; ?>" <?php echo (($_POST['member_id'] ?? '') == $member['id']) ? 'selected' : ''; ?>>
                                <?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="trainer_id">Trainer <span class="required">*</span></label>
                    <select id="trainer_id" name="trainer_id" class="form-control" required>
                        <option value="">Select Trainer</option>
                        <?php foreach ($trainers as $trainer): ?>
                            <option value="<?php echo $trainer['id']; ?>" <?php echo (($_POST['trainer_id'] ?? '') == $trainer['id']) ? 'selected' : ''; ?>>
                                <?php echo sanitize_input($trainer['first_name'] . ' ' . $trainer['last_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="plan_name">Plan Name <span class="required">*</span></label>
                <input type="text" id="plan_name" name="plan_name" class="form-control" required
                    placeholder="e.g., Muscle Building Program"
                    value="<?php echo sanitize_input($_POST['plan_name'] ?? ''); ?>">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control"
                    placeholder="Describe the workout plan details..."><?php echo sanitize_input($_POST['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date <span class="required">*</span></label>
                    <input type="date" id="start_date" name="start_date" class="form-control" required
                        value="<?php echo $_POST['start_date'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="end_date">End Date <span class="required">*</span></label>
                    <input type="date" id="end_date" name="end_date" class="form-control" required
                        value="<?php echo $_POST['end_date'] ?? date('Y-m-d', strtotime('+3 months')); ?>">
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Plan</button>
                <a href="workouts_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>


