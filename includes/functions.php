<?php

// Sanitize output to prevent XSS attacks
function sanitize_input($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Generate CSRF token for form security
function generate_csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Check if membership is still valid
function check_membership_status($expiry_date)
{
    $expiry = new DateTime($expiry_date);
    $today = new DateTime();
    return $expiry >= $today;
}

// Redirect to another page
function redirect($url)
{
    header("Location: " . $url);
    exit();
}

// Format date for display
function format_date($date)
{
    return date('M d, Y', strtotime($date));
}

// Get CSS class for status badge
function get_status_class($status)
{
    switch ($status) {
        case 'Active':
            return 'status-active';
        case 'Expired':
            return 'status-expired';
        case 'Suspended':
        case 'Inactive':
            return 'status-suspended';
        default:
            return '';
    }
}

// Validate email format
function validate_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validate phone number format
function validate_phone($phone)
{
    return preg_match('/^[0-9\-\+\(\)\s]{10,20}$/', $phone);
}

// Calculate age from date of birth
function calculate_age($dob)
{
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    return $today->diff($birthDate)->y;
}

// Validate password strength
function validate_password($password)
{
    // At least 6 characters, one uppercase, one lowercase, one number
    return strlen($password) >= 6 
        && preg_match('/[A-Z]/', $password) 
        && preg_match('/[a-z]/', $password) 
        && preg_match('/[0-9]/', $password);
}
?>