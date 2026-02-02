<?php
// Authentication and Authorization Functions

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Check if user is admin
function is_admin()
{
    return is_logged_in() && $_SESSION['role'] === 'admin';
}

// Check if user is client
function is_client()
{
    return is_logged_in() && $_SESSION['role'] === 'client';
}

// Require user to be logged in
function require_login()
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

// Require user to be admin
function require_admin()
{
    require_login();
    if (!is_admin()) {
        redirect('dashboard.php');
    }
}

// Get current user ID
function get_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

// Get current user role
function get_user_role()
{
    return $_SESSION['role'] ?? null;
}

// Get current member ID (for clients)
function get_member_id()
{
    return $_SESSION['member_id'] ?? null;
}

// Get current username
function get_username()
{
    return $_SESSION['username'] ?? null;
}

// Login user and create session
function login_user($user_id, $username, $role, $member_id = null)
{
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    if ($member_id) {
        $_SESSION['member_id'] = $member_id;
    }
    session_regenerate_id(true);
}

// Logout user and destroy session
function logout_user()
{
    $_SESSION = array();
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    session_destroy();
}
?>