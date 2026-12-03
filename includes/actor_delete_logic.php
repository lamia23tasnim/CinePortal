<?php
// Actor deletion logic (admin only)
if (isset($_POST['delete_actor_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $actor_id = intval($_POST['delete_actor_id']);
    // Determine if on movie or series page
    if (isset($movieID)) {
        $redirect = "movie.php?id=$movieID";
    } elseif (isset($seriesID)) {
        $redirect = "series.php?id=$seriesID";
    } else {
        $redirect = "/CSE370_cineportal_project/pages/search.php";
    }
    $conn->query("DELETE FROM actors WHERE actorID=$actor_id");
    header("Location: $redirect");
    exit;
}
