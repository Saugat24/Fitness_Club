<?php
// Page setup and authentication
$page_title = 'Upload Profile Picture';
require_once '../includes/header.php';
require_login();
require_admin();

// Get member ID from URL parameter
$member_id = $_GET['id'] ?? 0;

// Initialize message variables
$success = '';
$error = '';

// Fetch member details
$stmt = $pdo->prepare("SELECT id, first_name, last_name, profile_picture FROM members WHERE id = ?");
$stmt->execute([$member_id]);
$member = $stmt->fetch();

// Redirect if member not found
if (!$member) {
    redirect('members_list.php');
}

// Process file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if file was uploaded successfully
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === 0) {
        $file = $_FILES['profile_picture'];
        
        // Validate file type
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($file['type'], $allowed_types)) {
            $error = 'Only JPG and PNG images are allowed.';
        }
        // Validate file size (max 2MB)
        elseif ($file['size'] > 2 * 1024 * 1024) {
            $error = 'File size must be less than 2MB.';
        }
        else {
            // Generate unique filename
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'member_' . $member_id . '_' . time() . '.' . $extension;
            $upload_path = '../uploads/profile_pictures/' . $filename;
            
            // Delete old profile picture if exists
            if ($member['profile_picture'] && file_exists('../uploads/profile_pictures/' . $member['profile_picture'])) {
                unlink('../uploads/profile_pictures/' . $member['profile_picture']);
            }
            
            // Move uploaded file
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                // Update database
                $stmt = $pdo->prepare("UPDATE members SET profile_picture = ? WHERE id = ?");
                $stmt->execute([$filename, $member_id]);
                
                $success = 'Profile picture uploaded successfully!';
                $member['profile_picture'] = $filename;
            } else {
                $error = 'Failed to upload file.';
            }
        }
    } else {
        $error = 'Please select an image file.';
    }
}
?>

<div class="container">
    <h1 class="page-title"><i class="fas fa-image"></i> Upload Profile Picture</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo sanitize_input($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo sanitize_input($error); ?></div>
    <?php endif; ?>

    <div class="card card-centered">
        <h2><?php echo sanitize_input($member['first_name'] . ' ' . $member['last_name']); ?></h2>
        
        <?php if ($member['profile_picture']): ?>
            <div class="text-center mb-20">
                <img src="../uploads/profile_pictures/<?php echo sanitize_input($member['profile_picture']); ?>" 
                     alt="Profile Picture" class="profile-picture-preview">
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="profile_picture">Select Profile Picture <span class="required">*</span></label>
                <input type="file" id="profile_picture" name="profile_picture" class="form-control" 
                       accept="image/jpeg,image/jpg,image/png" required>
                <small class="text-small">Allowed: JPG, PNG only. Max size: 2MB</small>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload Picture</button>
                <a href="members_view.php?id=<?php echo $member_id; ?>" class="btn btn-cancel"><i class="fas fa-times"></i> Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>