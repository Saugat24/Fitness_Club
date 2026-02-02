<?php
// Page setup and admin authentication
$page_title = 'Edit Member';
require_once '../includes/header.php';
require_admin();

// Initialize message variables
$success = '';
$error = '';

// Get member ID from URL parameter
$member_id = $_GET['id'] ?? 0;

// Fetch member data
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch();

// Redirect if member not found
if (!$member) {
    redirect('members_list.php');
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $dob = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $join_date = $_POST['join_date'] ?? '';
    $membership_type = $_POST['membership_type'] ?? '';
    $membership_start = $_POST['membership_start'] ?? '';
    $membership_expiry = $_POST['membership_expiry'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone)) {
        $error = 'Please fill in all required fields.';
    } elseif (!validate_email($email)) {
        $error = 'Invalid email format.';
    } elseif (!validate_phone($phone)) {
        $error = 'Invalid phone format.';
    } else {
        try {
            // Check if email exists for other members
            $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ? AND id != ?");
            $stmt->execute([$email, $member_id]);
            if ($stmt->fetch()) {
                $error = 'Email already exists.';
            } else {
                // Update member using prepared statement
                $stmt = $pdo->prepare("
                    UPDATE members SET 
                        first_name = ?, last_name = ?, email = ?, phone = ?, 
                        date_of_birth = ?, gender = ?, address = ?, join_date = ?,
                        membership_type = ?, membership_start = ?, membership_expiry = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $first_name,
                    $last_name,
                    $email,
                    $phone,
                    $dob,
                    $gender,
                    $address,
                    $join_date,
                    $membership_type,
                    $membership_start,
                    $membership_expiry,
                    $status,
                    $member_id
                ]);

                $success = 'Member updated successfully!';

                // Refresh member data
                $stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
                $stmt->execute([$member_id]);
                $member = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $error = 'Error updating member: ' . $e->getMessage();
        }
    }
    }
}

?>

<div class="container">
    <h1 class="page-title">Edit Member</h1>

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
        <form method="POST" action="" class="validate-form" id="memberForm">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <h3>Personal Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name <span class="required">*</span></label>
                    <input type="text" id="first_name" name="first_name" class="form-control" required
                        value="<?php echo sanitize_input($member['first_name']); ?>">
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name <span class="required">*</span></label>
                    <input type="text" id="last_name" name="last_name" class="form-control" required
                        value="<?php echo sanitize_input($member['last_name']); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control" required
                        value="<?php echo sanitize_input($member['email']); ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone <span class="required">*</span></label>
                    <input type="text" id="phone" name="phone" class="form-control" required
                        value="<?php echo sanitize_input($member['phone']); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth <span class="required">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required
                        value="<?php echo $member['date_of_birth']; ?>">
                </div>
                <div class="form-group">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="Male" <?php echo ($member['gender'] === 'Male') ? 'selected' : ''; ?>>Male
                        </option>
                        <option value="Female" <?php echo ($member['gender'] === 'Female') ? 'selected' : ''; ?>>Female
                        </option>
                        <option value="Other" <?php echo ($member['gender'] === 'Other') ? 'selected' : ''; ?>>Other
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address"
                    class="form-control"><?php echo sanitize_input($member['address']); ?></textarea>
            </div>

            <h3 class="mt-20">Membership Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="join_date">Join Date <span class="required">*</span></label>
                    <input type="date" id="join_date" name="join_date" class="form-control" required
                        value="<?php echo $member['join_date']; ?>">
                </div>
                <div class="form-group">
                    <label for="membership_type">Membership Type <span class="required">*</span></label>
                    <select id="membership_type" name="membership_type" class="form-control" required>
                        <option value="Basic" <?php echo ($member['membership_type'] === 'Basic') ? 'selected' : ''; ?>>
                            Basic</option>
                        <option value="Premium" <?php echo ($member['membership_type'] === 'Premium') ? 'selected' : ''; ?>>Premium</option>
                        <option value="VIP" <?php echo ($member['membership_type'] === 'VIP') ? 'selected' : ''; ?>>VIP
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="membership_start">Membership Start <span class="required">*</span></label>
                    <input type="date" id="membership_start" name="membership_start" class="form-control" required
                        value="<?php echo $member['membership_start']; ?>">
                </div>
                <div class="form-group">
                    <label for="membership_expiry">Membership Expiry <span class="required">*</span></label>
                    <input type="date" id="membership_expiry" name="membership_expiry" class="form-control" required
                        value="<?php echo $member['membership_expiry']; ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Active" <?php echo ($member['status'] === 'Active') ? 'selected' : ''; ?>>Active
                    </option>
                    <option value="Expired" <?php echo ($member['status'] === 'Expired') ? 'selected' : ''; ?>>Expired
                    </option>
                    <option value="Suspended" <?php echo ($member['status'] === 'Suspended') ? 'selected' : ''; ?>>
                        Suspended</option>
                </select>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Member</button>
                <a href="members_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
