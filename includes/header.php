<?php

// Include required files
require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Set page title
$page_title = isset($page_title) ? $page_title : 'Fitness Club';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo sanitize_input($page_title); ?>
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body<?php echo (!is_admin() && is_logged_in()) ? ' class="client-dashboard"' : ''; ?>>
    <?php if (is_logged_in()): ?>
        <header class="header">
            <div class="header-container">
                <div class="logo"><i class="fas fa-dumbbell"></i> Herald Fitness Club</div>
                <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                    <i class="fas fa-bars"></i>
                </button>
                <nav>
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <?php if (is_admin()): ?>
                            <li><a href="members_list.php">Members</a></li>
                            <li><a href="trainers_list.php">Trainers</a></li>
                            <li><a href="workouts_list.php">Workouts</a></li>
                            <li><a href="attendance_list.php">Attendance</a></li>
                            <li><a href="search.php">Search</a></li>
                        <?php else: ?>
                            <li><a href="members_view.php?id=<?php echo get_member_id(); ?>">My
                                    Profile</a></li>
                            <li><a href="workouts_list.php">My Workouts</a></li>
                            <li><a href="attendance_list.php">My Attendance</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <div class="user-info">
                    <button class="theme-toggle" id="themeToggle" title="Toggle Dark Mode">
                        <i class="fas fa-moon"></i>
                    </button>
                    Welcome,
                    <?php echo sanitize_input(ucfirst(get_username())); ?>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </header>
    <?php endif; ?>