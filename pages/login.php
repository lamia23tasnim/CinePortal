<?php
include '../includes/db.php';
include '../includes/header.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['userID'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: /CSE370_cineportal_project/index.php');
            exit;
        } else {
            $msg = 'Invalid password!';
        }
    } else {
        $msg = 'No user found!';
    }
}
?>
<div class="container">
    <h2>Login</h2>
    <form method="post">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <div style="color: #ff9800; margin-top: 10px;"> <?php echo $msg; ?> </div>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
