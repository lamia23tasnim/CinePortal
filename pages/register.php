<?php
include '../includes/db.php';
include '../includes/header.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = isset($_POST['role']) && $_POST['role'] === 'admin' ? 'admin' : 'user';
    $check = $conn->query("SELECT userID FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $msg = 'Email already registered!';
    } else {
        $conn->query("INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$password', '$role')");
        $msg = 'Registration successful! <a href=\"login.php\">Login here</a>.';
    }
}
?>
<div class="container">
    <h2>Register</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <label>Role:
            <select name="role">
                <option value="user">Normal User</option>
                <option value="admin">Admin User</option>
            </select>
        </label>
        <button type="submit">Register</button>
        <div style="color: #ff9800; margin-top: 10px;"> <?php echo $msg; ?> </div>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
