<?php
// Movie deletion logic (admin only)
if (isset($_POST['delete_movie']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $conn->query("DELETE FROM content WHERE content_id=" . $movie['content_id']);
    header("Location: /CSE370_cineportal_project/pages/search.php");
    exit;
}
