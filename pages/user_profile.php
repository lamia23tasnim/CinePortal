<?php
// pages/user_profile.php
include '../includes/db.php';
include '../includes/header.php';
$userID = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user = $conn->query("SELECT username FROM users WHERE userID=$userID")->fetch_assoc();
if (!$user) {
    echo '<div class="container"><h2>User not found.</h2></div>';
    include '../includes/footer.php';
    exit;
}
// Favourites
$fav = $conn->query("SELECT c.title, f.content_type, f.content_id FROM favourites f JOIN content c ON f.content_id = c.content_id WHERE f.user_id=$userID");
// Watchlist
$wl = $conn->query("SELECT c.title, w.content_type, w.content_id FROM watchlist w JOIN content c ON w.content_id = c.content_id WHERE w.user_id=$userID");
// Recent comment
$comment = $conn->query("SELECT cm.comment, cm.content_type, cm.content_id, c.title FROM comments cm JOIN content c ON cm.content_id = c.content_id WHERE cm.user_id=$userID ORDER BY cm.commentID DESC LIMIT 1")->fetch_assoc();
?>
<div class="container">
    <div class="profile-card" style="background:#222d; color:#e3f6fc; border-radius:20px; box-shadow:0 4px 24px #11998e44; padding:32px 40px; min-width:320px; max-width:480px; margin:32px auto;">
        <h2 style="margin-top:0; text-align:center; font-size:2em;">👤 <?php echo htmlspecialchars($user['username']); ?></h2>
        <hr style="border:1px solid #38ef7d; margin:18px 0;">
        <div style="margin-bottom:18px;">
            <h3 style="color:#38ef7d; margin-bottom:8px;">Favourite Movies/Series</h3>
            <?php if($fav && $fav->num_rows > 0): ?>
                <ul style="padding-left:18px;">
                <?php while($f = $fav->fetch_assoc()): ?>
                    <li>
                        <?php
                        if ($f['content_type'] == 'movie') {
                            $link = 'movie.php?id=' . $f['content_id'];
                        } else {
                            $sid = $conn->query("SELECT seriesID FROM series WHERE content_id=" . intval($f['content_id']))->fetch_assoc();
                            $link = $sid ? ('series.php?id=' . $sid['seriesID']) : '#';
                        }
                        ?>
                        <a href="<?php echo $link; ?>" style="color:#38ef7d; text-decoration:underline; font-weight:bold;">
                            <?php echo htmlspecialchars($f['title']); ?> (<?php echo ucfirst($f['content_type']); ?>)
                        </a>
                    </li>
                <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p style="color:#bbb;">No favourites yet.</p>
            <?php endif; ?>
        </div>
        <div style="margin-bottom:18px;">
            <h3 style="color:#38ef7d; margin-bottom:8px;">Watchlist</h3>
            <?php if($wl && $wl->num_rows > 0): ?>
                <ul style="padding-left:18px;">
                <?php while($w = $wl->fetch_assoc()): ?>
                    <li>
                        <?php
                        if ($w['content_type'] == 'movie') {
                            $link = 'movie.php?id=' . $w['content_id'];
                        } else {
                            $sid = $conn->query("SELECT seriesID FROM series WHERE content_id=" . intval($w['content_id']))->fetch_assoc();
                            $link = $sid ? ('series.php?id=' . $sid['seriesID']) : '#';
                        }
                        ?>
                        <a href="<?php echo $link; ?>" style="color:#38ef7d; text-decoration:underline; font-weight:bold;">
                            <?php echo htmlspecialchars($w['title']); ?> (<?php echo ucfirst($w['content_type']); ?>)
                        </a>
                    </li>
                <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p style="color:#bbb;">No items in watchlist.</p>
            <?php endif; ?>
        </div>
        <div>
            <h3 style="color:#38ef7d; margin-bottom:8px;">Recent Comment</h3>
            <?php if($comment): ?>
                <span style="font-style:italic; color:#fff;">"<?php echo htmlspecialchars($comment['comment']); ?>"</span><br>
                <?php
                if ($comment['content_type'] == 'movie') {
                    $link = 'movie.php?id=' . $comment['content_id'];
                } else {
                    $sid = $conn->query("SELECT seriesID FROM series WHERE content_id=" . intval($comment['content_id']))->fetch_assoc();
                    $link = $sid ? ('series.php?id=' . $sid['seriesID']) : '#';
                }
                ?>
                <span style="color:#38ef7d;">on <a href="<?php echo $link; ?>" style="color:#38ef7d; text-decoration:underline; font-weight:bold;">
                    <?php echo htmlspecialchars($comment['title']); ?> (<?php echo ucfirst($comment['content_type']); ?>)
                </a></span>
            <?php else: ?>
                <p style="color:#bbb;">No comments yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
