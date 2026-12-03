<?php
// pages/public_profiles.php
include '../includes/db.php';
include '../includes/header.php';
?>
<div class="container">
    <h2>Public User Profiles</h2>
    <div style="display:flex; flex-wrap:wrap; gap:24px;">
    <?php
    $users = $conn->query("SELECT userID, username FROM users ORDER BY username ASC");
    if ($users && $users->num_rows > 0) {
        while($u = $users->fetch_assoc()) {
            echo '<div style="background:#222d; color:#e3f6fc; border-radius:16px; box-shadow:0 2px 12px #11998e44; padding:24px; min-width:200px; text-align:center;">';
            echo '<h3 style="margin-top:0;">👤 ' . htmlspecialchars($u['username']) . '</h3>';
            echo '<a href="user_profile.php?id=' . $u['userID'] . '" style="color:#38ef7d; text-decoration:underline; font-weight:bold;">View Profile</a>';
            echo '</div>';
        }
    } else {
        echo '<div>No users found.</div>';
    }
    ?>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
