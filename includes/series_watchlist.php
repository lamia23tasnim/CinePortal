<?php
// Watchlist button for series (Zimam)
if(isset($_SESSION['user_id'])): ?>
    <button id="wlBtn" class="<?php echo $isWatchlisted ? 'watchlisted' : ''; ?>" style="width:auto;" onclick="toggleWatchlist(<?php echo $series['content_id']; ?>, 'series', <?php echo $isWatchlisted ? 'true' : 'false'; ?>, this)"><?php echo $isWatchlisted ? 'Remove from Watchlist' : 'Add to Watchlist'; ?></button>
<?php endif; ?>
