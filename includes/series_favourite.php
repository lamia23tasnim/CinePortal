<?php
// Favourite button for series (Roman)
if(isset($_SESSION['user_id'])): ?>
    <button id="favBtn" class="<?php echo $isFavourited ? 'favourited' : ''; ?>" style="width:auto; margin-right:10px;" onclick="toggleFavourite(<?php echo $series['content_id']; ?>, 'series', <?php echo $isFavourited ? 'true' : 'false'; ?>, this)"><?php echo $isFavourited ? 'Unfavourite' : 'Mark as Favourite'; ?></button>
<?php endif; ?>
