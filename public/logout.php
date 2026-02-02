<?php
// Include required files
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Logout user and redirect to login page
logout_user();
redirect('login.php');
?>


