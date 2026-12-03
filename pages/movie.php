<?php
include '../includes/db.php'; // (General)
include '../includes/header.php'; // (General)

// Get movieID from URL
$movieID = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get movie and content details
$movie = $conn->query("SELECT m.movieID, c.title, c.description, c.genre, c.release_year, c.content_id FROM movies m JOIN content c ON m.content_id = c.content_id WHERE m.movieID=$movieID")->fetch_assoc();

// Get comments for this movie
$comments = $conn->query("SELECT cm.*, u.username FROM comments cm JOIN users u ON cm.user_id = u.userID WHERE cm.content_id=" . ($movie ? $movie['content_id'] : 0) . " AND cm.content_type='movie' ORDER BY cm.commentID DESC");

// Check if user has favourited or watchlisted
$isFavourited = false;
$isWatchlisted = false;
if (isset($_SESSION['user_id']) && $movie) {
    $uid = $_SESSION['user_id'];
    $cid = $movie['content_id'];
    $fav = $conn->query("SELECT 1 FROM favourites WHERE user_id=$uid AND content_id=$cid AND content_type='movie'");
    $wl = $conn->query("SELECT 1 FROM watchlist WHERE user_id=$uid AND content_id=$cid AND content_type='movie'");
    $isFavourited = $fav && $fav->num_rows > 0;
    $isWatchlisted = $wl && $wl->num_rows > 0;
    // (Zimam & Roman: Explain how favorite/watchlist status is checked)
}

// Handle comment/rating submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $content_id = $movie['content_id'];
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    if ($comment !== '') {
        $comment = $conn->real_escape_string($comment);
        $conn->query("INSERT INTO comments (user_id, content_id, content_type, comment) VALUES ($user_id, $content_id, 'movie', '$comment')");
        // (Lamia: Explain how comments are inserted)
    }
    if ($rating > 0) {
        $conn->query("INSERT INTO ratings (content_type, contentID, userID, rating) VALUES ('movie', $content_id, $user_id, $rating)");
        // (Lamia: Explain how ratings are inserted)
    }
    header("Location: movie.php?id=$movieID");
    exit;
}

// Movie and actor deletion logic
include '../includes/movie_delete_logic.php'; // (Zimam)
include '../includes/actor_delete_logic.php'; // (Zimam)

?>
<script src="/CSE370_cineportal_project/js/favourite.js"></script> <!-- Favourite button logic -->
<script src="/CSE370_cineportal_project/js/watchlist.js"></script> <!-- Watchlist button logic -->
<div class="container">
    <?php if($movie): ?>
        <h2><?php echo htmlspecialchars($movie['title']); ?></h2>
        <p><?php echo htmlspecialchars($movie['description']); ?></p>
        <p><b>Genre:</b> <?php echo htmlspecialchars($movie['genre']); ?></p>
        <p><b>Release Year:</b> <?php echo htmlspecialchars($movie['release_year']); ?></p>
        <p><b>Type:</b> Movie</p>
    <?php include '../includes/movie_favourite.php'; ?> <!-- (Roman) -->
    <?php include '../includes/movie_watchlist.php'; ?> <!-- (Zimam) -->
    <?php include '../includes/movie_admin_controls.php'; ?> <!-- (Zimam) -->
        <?php include '../includes/actor_section.php'; ?> <!-- (Zimam) -->
    <?php include '../includes/movie_comments_ratings.php'; ?> <!-- (Lamia) -->

    <?php else: ?>
        <p>Movie not found.</p>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?> // (General)
