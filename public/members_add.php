<?php
// Page setup and admin authentication
$page_title = 'Add Member';
require_once '../includes/header.php';
require_admin();

// Initialize message variables
$success = '';
$error = '';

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
    $create_account = isset($_POST['create_account']);
    $profile_picture = null;

    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone)) {
        $error = 'Please fill in all required fields.';
    } elseif ($create_account && (empty($_POST['username']) || empty($_POST['password']))) {
        $error = 'Please enter both username and password for the client account.';
    } elseif ($create_account && !validate_password($_POST['password'])) {
        $error = 'Password must be at least 6 characters with one uppercase, one lowercase, and one number.';
    } elseif (!validate_email($email)) {
        $error = 'Invalid email format.';
    } elseif (!validate_phone($phone)) {
        $error = 'Invalid phone format.';
    } else {
        // Handle profile picture upload
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
            $file = $_FILES['profile_picture'];
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
            
            if (!in_array($file['type'], $allowed_types)) {
                $error = 'Only JPG and PNG images are allowed.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $error = 'File size must be less than 2MB.';
            } else {
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'member_' . time() . '_' . rand(1000, 9999) . '.' . $extension;
                $upload_path = '../uploads/profile_pictures/' . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $profile_picture = $filename;
                } else {
                    $error = 'Failed to upload profile picture.';
                }
            }
        }
        
        if (!$error) {
            try {
                // Check if email already exists
                $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ?");
                $stmt->execute([$email]);
                if ($stmt->fetch()) {
                    $error = 'Email already exists.';
                } elseif ($create_account) {
                    // Check if username already exists
                    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                    $stmt->execute([trim($_POST['username'])]);
                    if ($stmt->fetch()) {
                        $error = 'Username already exists. Please choose another.';
                    }
                }

                if (!$error) {
                    // Insert member using prepared statement
                    $stmt = $pdo->prepare("
                    INSERT INTO members (first_name, last_name, email, phone, profile_picture, date_of_birth, gender, address, 
                                       join_date, membership_type, membership_start, membership_expiry, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $first_name,
                    $last_name,
                    $email,
                    $phone,
                    $profile_picture,
                    $dob,
                    $gender,
                    $address,
                    $join_date,
                    $membership_type,
                    $membership_start,
                    $membership_expiry,
                    $status
                ]);

                $member_id = $pdo->lastInsertId();

                // Create user account if requested
                if ($create_account) {
                    $username = trim($_POST['username']);
                    $password = $_POST['password'];
                    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, password, role, member_id)
                        VALUES (?, ?, 'client', ?)
                    ");
                    $stmt->execute([$username, $hashed_password, $member_id]);
                }

                    $success = 'Member added successfully!';
                    // Clear form
                    $_POST = array();
                }
            } catch (PDOException $e) {
                $error = 'Error adding member: ' . $e->getMessage();
            }
        }
    }
}
}
?>

<div class="container">
    <h1 class="page-title">Add New Member</h1>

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
        <form method="POST" action="" enctype="multipart/form-data" class="validate-form" id="memberForm">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <h3>Personal Information</h3>
            
            <div class="form-group">
                <label for="profile_picture">Profile Picture</label>
                <input type="file" id="profile_picture" name="profile_picture" class="form-control" 
                       accept="image/jpeg,image/jpg,image/png">
                <small class="text-small">Optional. Allowed: JPG, PNG only. Max size: 2MB</small>
            </div>
            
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
                    <label for="date_of_birth">Date of Birth <span class="required">*</span></label>
                    <input type="date" id="date_of_birth" name="date_of_birth" class="form-control" required
                        value="<?php echo $_POST['date_of_birth'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label for="gender">Gender <span class="required">*</span></label>
                    <select id="gender" name="gender" class="form-control" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?php echo (($_POST['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male
                        </option>
                        <option value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>
                            Female</option>
                        <option value="Other" <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'selected' : ''; ?>>
                            Other</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address"
                    class="form-control"><?php echo sanitize_input($_POST['address'] ?? ''); ?></textarea>
            </div>

            <h3 class="mt-20">Membership Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="join_date">Join Date <span class="required">*</span></label>
                    <input type="date" id="join_date" name="join_date" class="form-control" required
                        value="<?php echo $_POST['join_date'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="membership_type">Membership Type <span class="required">*</span></label>
                    <select id="membership_type" name="membership_type" class="form-control" required>
                        <option value="">Select Type</option>
                        <option value="Basic" <?php echo (($_POST['membership_type'] ?? '') === 'Basic') ? 'selected' : ''; ?>>Basic</option>
                        <option value="Premium" <?php echo (($_POST['membership_type'] ?? '') === 'Premium') ? 'selected' : ''; ?>>Premium</option>
                        <option value="VIP" <?php echo (($_POST['membership_type'] ?? '') === 'VIP') ? 'selected' : ''; ?>>VIP</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="membership_start">Membership Start <span class="required">*</span></label>
                    <input type="date" id="membership_start" name="membership_start" class="form-control" required
                        value="<?php echo $_POST['membership_start'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label for="membership_expiry">Membership Expiry <span class="required">*</span></label>
                    <input type="date" id="membership_expiry" name="membership_expiry" class="form-control" required
                        value="<?php echo $_POST['membership_expiry'] ?? date('Y-m-d', strtotime('+1 year')); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" class="form-control" required>
                    <option value="Active" <?php echo (($_POST['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>
                        Active</option>
                    <option value="Expired" <?php echo (($_POST['status'] ?? '') === 'Expired') ? 'selected' : ''; ?>>
                        Expired</option>
                    <option value="Suspended" <?php echo (($_POST['status'] ?? '') === 'Suspended') ? 'selected' : ''; ?>>
                        Suspended</option>
                </select>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" id="create_account" name="create_account" value="1" checked>
                    Create client account
                </label>
            </div>

            <div id="account_fields">
                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" class="form-control"
                            placeholder="Enter username"
                            value="<?php echo sanitize_input($_POST['username'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="password">Account Password <span class="required">*</span></label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Enter password" minlength="6">
                        <small class="text-small">Min 6 characters with uppercase, lowercase & number</small>
                    </div>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Member</button>
                <a href="members_list.php" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>