<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cine Portal</title>
    <link rel="stylesheet" href="/CSE370_cineportal_project/css/style.css">
</head>
<body>

<nav>
    <a href="/CSE370_cineportal_project/index.php">Home</a>
    <a href="/CSE370_cineportal_project/pages/search.php">Search</a>
    <a href="/CSE370_cineportal_project/pages/public_profiles.php">Public User Profile</a>
    <?php if(isset($_SESSION['user_id'])): ?>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="/CSE370_cineportal_project/pages/add_content.php">Add Content</a>
        <?php endif; ?>
        <a href="/CSE370_cineportal_project/pages/logout.php">Logout</a>
    <?php else: ?>
        <a href="/CSE370_cineportal_project/pages/login.php">Login</a>
        <a href="/CSE370_cineportal_project/pages/register.php">Register</a>
    <?php endif; ?>
</nav>


