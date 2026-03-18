<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>EventFlow</title>
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body>

<nav>
    <a href="<?php echo BASE_URL; ?>" class="nav-brand">EventFlow</a>
    <ul class="nav-links">
        <li><a href="<?php echo BASE_URL; ?>">Browse Events</a></li>
        <?php if(isLoggedIn()): ?>
            <li><a href="<?php echo BASE_URL; ?>/my-bookings.php">My Tickets</a></li>
            <?php if(isAdmin()): ?>
                <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Admin Dashboard</a></li>
            <?php endif; ?>
            <li><span class="btn btn-ghost" style="cursor: default; opacity: 0.7;">Hi, <?php echo $_SESSION['user_name']; ?></span></li>
            <li><a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-ghost">Logout</a></li>
        <?php else: ?>
            <li><a href="<?php echo BASE_URL; ?>/login.php">User Login</a></li>
            <li><a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-ghost" style="border-color: var(--accent); color: var(--accent);"><i data-lucide="shield-check" style="width: 16px;"></i> Admin Area</a></li>
            <li><a href="<?php echo BASE_URL; ?>/register.php" class="btn btn-primary">Sign Up</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="content-wrapper">
