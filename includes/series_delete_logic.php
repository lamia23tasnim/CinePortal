<?php
// Series deletion logic (admin only)
if (isset($_POST['delete_series']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $conn->query("DELETE FROM content WHERE content_id=" . $series['content_id']);
    header("Location: /CSE370_cineportal_project/pages/search.php");
    exit;
}
