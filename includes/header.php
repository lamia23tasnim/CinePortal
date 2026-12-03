
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect local XAMPP or Railway hosting
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');

if (
    strpos($host, 'localhost') !== false ||
    strpos($host, '127.0.0.1') !== false
) {
    define('CINEPORTAL_BASE_URL', '/CSE370_cineportal_project');
} else {
    define('CINEPORTAL_BASE_URL', '');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cine Portal</title>

    <link rel="stylesheet"
          href="<?= CINEPORTAL_BASE_URL ?>/css/style.css">
</head>

<body>

<nav>
    <a href="<?= CINEPORTAL_BASE_URL ?>/index.php">Home</a>

    <a href="<?= CINEPORTAL_BASE_URL ?>/pages/search.php">Search</a>

    <a href="<?= CINEPORTAL_BASE_URL ?>/pages/public_profiles.php">
        Public User Profile
    </a>

    <?php if (isset($_SESSION['user_id'])): ?>

        <?php if (
            isset($_SESSION['role']) &&
            $_SESSION['role'] === 'admin'
        ): ?>
            <a href="<?= CINEPORTAL_BASE_URL ?>/pages/add_content.php">
                Add Content
            </a>
        <?php endif; ?>

        <a href="<?= CINEPORTAL_BASE_URL ?>/pages/logout.php">
            Logout
        </a>

    <?php else: ?>

        <a href="<?= CINEPORTAL_BASE_URL ?>/pages/login.php">
            Login
        </a>

        <a href="<?= CINEPORTAL_BASE_URL ?>/pages/register.php">
            Register
        </a>

    <?php endif; ?>

</nav>
</body>
</html>
