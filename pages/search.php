<?php
include '../includes/db.php';
include '../includes/header.php';
$search = '';
$results = [];
if (isset($_GET['q'])) {
    $search = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT c.*, m.movieID, s.seriesID
            FROM content c
            LEFT JOIN movies m ON c.content_id = m.content_id
            LEFT JOIN series s ON c.content_id = s.content_id
            WHERE c.title LIKE '%$search%' OR c.description LIKE '%$search%'";
    $results = $conn->query($sql);
}
?>
<div class="container">
    <h2>Search Movies & Series</h2>
    <form method="get">
        <input type="text" name="q" placeholder="Search for movies or series..." value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
    </form>
    <?php if(isset($_GET['q'])): ?>
        <h3>Results for "<?php echo htmlspecialchars($search); ?>":</h3>
        <?php if($results && $results->num_rows > 0): ?>
            <ul>
            <?php while($row = $results->fetch_assoc()): ?>
                <li>
                    <?php if($row['movieID']): ?>
                        <a href="movie.php?id=<?php echo $row['movieID']; ?>" style="color:#ff9800; font-weight:bold;"> <?php echo htmlspecialchars($row['title']); ?> </a>
                        <span style="color:#aaa;">(Movie)</span>
                    <?php elseif($row['seriesID']): ?>
                        <a href="series.php?id=<?php echo $row['seriesID']; ?>" style="color:#00bcd4; font-weight:bold;"> <?php echo htmlspecialchars($row['title']); ?> </a>
                        <span style="color:#aaa;">(Series)</span>
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No results found.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
