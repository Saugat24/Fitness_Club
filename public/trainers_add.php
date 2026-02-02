<?php
// Page setup and admin authentication
$page_title = 'Add Trainer';
require_once '../includes/header.php';
require_admin();

// Initialize message variables
$success = '';
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize form inputs
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $experience_years = intval($_POST['experience_years'] ?? 0);
    $status = $_POST['status'] ?? 'Active';

    // Validate all required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($specialization)) {
        $error = 'Please fill in all required fields.';
    } elseif (!validate_email($email)) {
        $error = 'Invalid email format.';
    } elseif (!validate_phone($phone)) {
        $error = 'Invalid phone format.';
    } else {
        // Proceed with database operations
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM trainers WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email already exists.';
            } else {
                // Insert new trainer into database
                $stmt = $pdo->prepare("
                    INSERT INTO trainers (first_name, last_name, email, phone, specialization, experience_years, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$first_name, $last_name, $email, $phone, $specialization, $experience_years, $status]);
                $success = 'Trainer added successfully!';
                $_POST = array();
            }
        } catch (PDOException $e) {
            $error = 'Error adding trainer: ' . $e->getMessage();
        }
    }
}
?>

<div class="container">
    <h1 class="page-title">Add New Trainer</h1>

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
        <form method="POST" action="" class="validate-form" id="trainerForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name <span class="required">*</span></label>
                    <input type="text" id="first_name" name="first_name" class="form-control" required
                        value="<?php echo sanitize_input($_POST['first_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name <span class="required">*</span></label>
                    <input type="text" id="last_name" name="last_name" class="form-control" required
                        value="<?php echo sanitize_input($_POST['last_name'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" required
                        value="<?php echo sanitize_input($_POST['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone <span class="required">*</span></label>
                    <input type="text" id="phone" name="phone" class="form-control" required
                        value="<?php echo sanitize_input($_POST['phone'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="specialization">Specialization <span class="required">*</span></label>
                    <input type="text" id="specialization" name="specialization" class="form-control" required
                        placeholder="e.g., Strength Training, Cardio, Yoga"
                        value="<?php echo sanitize_input($_POST['specialization'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="experience_years">Experience (Years) <span class="required">*</span></label>
                    <input type="number" id="experience_years" name="experience_years" class="form-control" required
                        min="0" value="<?php echo sanitize_input($_POST['experience_years'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Active" <?php echo (($_POST['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>
                        Active</option>
                    <option value="Inactive" <?php echo (($_POST['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>
                        Inactive</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Trainer</button>
                <a href="trainers_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>