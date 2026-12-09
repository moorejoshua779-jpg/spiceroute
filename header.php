<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SpiceRoute Transit — Grenada Bus Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <nav class="container nav-bar" aria-label="Primary Navigation">
        <a href="index.php" class="brand">SpiceRoute Transit</a>
        <ul class="nav-links">
            <li><a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="routes.php" class="<?= $currentPage === 'routes.php' ? 'active' : '' ?>">Routes</a></li>
            <li><a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a></li>
            <li><a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a></li>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
<main class="container main-content">