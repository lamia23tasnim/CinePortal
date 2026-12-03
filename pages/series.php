<?php
include '../includes/db.php';
include '../includes/header.php';
$seriesID = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Get series and content details
$series = $conn->query("SELECT s.seriesID, c.title, c.description, c.genre, c.release_year, c.content_id FROM series s JOIN content c ON s.content_id = c.content_id WHERE s.seriesID=$seriesID")->fetch_assoc();
// Get comments for this series
$comments = $conn->query("SELECT cm.*, u.username FROM comments cm JOIN users u ON cm.user_id = u.userID WHERE cm.content_id=" . ($series ? $series['content_id'] : 0) . " AND cm.content_type='series' ORDER BY cm.commentID DESC");
// Check if user has favourited or watchlisted
$isFavourited = false;
$isWatchlisted = false;
if (isset($_SESSION['user_id']) && $series) {
    $uid = $_SESSION['user_id'];
    $cid = $series['content_id'];
    $fav = $conn->query("SELECT 1 FROM favourites WHERE user_id=$uid AND content_id=$cid AND content_type='series'");
    $wl = $conn->query("SELECT 1 FROM watchlist WHERE user_id=$uid AND content_id=$cid AND content_type='series'");
    $isFavourited = $fav && $fav->num_rows > 0;
    $isWatchlisted = $wl && $wl->num_rows > 0;
}
// Handle comment/rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $content_id = $series['content_id'];
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    if ($comment !== '') {
        $comment = $conn->real_escape_string($comment);
        $conn->query("INSERT INTO comments (user_id, content_id, content_type, comment) VALUES ($user_id, $content_id, 'series', '$comment')");
    }
    if ($rating > 0) {
        $conn->query("INSERT INTO ratings (content_type, contentID, userID, rating) VALUES ('series', $content_id, $user_id, $rating)");
    }
    header("Location: series.php?id=$seriesID");
    exit;
}
// Series and actor deletion logic
include '../includes/series_delete_logic.php';
include '../includes/actor_delete_logic.php';
?>
<script src="/CSE370_cineportal_project/js/favourite.js"></script> <!-- Favourite button logic -->
<script src="/CSE370_cineportal_project/js/watchlist.js"></script> <!-- Watchlist button logic -->
<div class="container">
    <?php if($series): ?>
        <h2><?php echo htmlspecialchars($series['title']); ?></h2>
        <p><?php echo htmlspecialchars($series['description']); ?></p>
        <p><b>Genre:</b> <?php echo htmlspecialchars($series['genre']); ?></p>
        <p><b>Release Year:</b> <?php echo htmlspecialchars($series['release_year']); ?></p>
        <p><b>Type:</b> Series</p>
    <?php include '../includes/series_favourite.php'; ?> <!-- (Roman) -->
    <?php include '../includes/series_watchlist.php'; ?> <!-- (Zimam) -->
        <?php include '../includes/series_actor_section.php'; ?>
    <?php include '../includes/series_admin_controls.php'; ?>
    <?php include '../includes/series_comments_ratings.php'; ?>

    <?php else: ?>
        <p>Series not found.</p>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
