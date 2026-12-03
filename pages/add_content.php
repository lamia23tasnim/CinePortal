<?php
include '../includes/db.php';
include '../includes/header.php';
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo '<div class="container"><p>Only admin users can add content. <a href="login.php">Login as admin</a>.</p></div>';
    include '../includes/footer.php';
    exit;
}
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $genre = $conn->real_escape_string($_POST['genre']);
    $release_year = intval($_POST['release_year']);
    $type = $conn->real_escape_string($_POST['type']);
    $actor_name = $conn->real_escape_string($_POST['actor_name']);
    $actor_bio = $conn->real_escape_string($_POST['actor_bio']);
    $actor_birthyear = intval($_POST['actor_birthyear']);
    $created_by = $_SESSION['user_id'];
    // Insert into content
    $conn->query("INSERT INTO content (title, description, genre, release_year, created_by) VALUES ('$title', '$description', '$genre', $release_year, $created_by)");
    $content_id = $conn->insert_id;
    if ($type === 'Movie') {
        $conn->query("INSERT INTO movies (content_id) VALUES ($content_id)");
        $movie_id = $conn->insert_id;
    } else {
        $conn->query("INSERT INTO series (content_id) VALUES ($content_id)");
        $series_id = $conn->insert_id;
    }
    // Insert actor
    $conn->query("INSERT INTO actors (name, bio, birthyear) VALUES ('$actor_name', '$actor_bio', $actor_birthyear)");
    $actor_id = $conn->insert_id;
    // Link actor to movie or series
    if ($type === 'Movie') {
        $conn->query("INSERT INTO movieactors (movieID, actorID) VALUES ($movie_id, $actor_id)");
    } else {
        $conn->query("INSERT INTO seriesactors (seriesID, actorID) VALUES ($series_id, $actor_id)");
    }
    $msg = 'Content and actor added successfully!';
}
?>
<div class="container">
    <h2>Add Movie/Series & Actor Info</h2>
    <form method="post">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="description" placeholder="Description" required></textarea>
        <input type="text" name="genre" placeholder="Genre" required>
        <input type="number" name="release_year" placeholder="Release Year" required>
        <label>Type:
            <select name="type">
                <option value="Movie">Movie</option>
                <option value="Series">Series</option>
            </select>
        </label>
        <input type="text" name="actor_name" placeholder="Actor Name" required>
        <textarea name="actor_bio" placeholder="Actor Bio" required></textarea>
        <input type="number" name="actor_birthyear" placeholder="Actor Birth Year" required>
        <button type="submit">Add</button>
        <div style="color: #00e676; margin-top: 10px;"> <?php echo $msg; ?> </div>
    </form>
</div>
<?php include '../includes/footer.php'; ?>
