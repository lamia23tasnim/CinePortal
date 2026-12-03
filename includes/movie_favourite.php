<?php
// Favourite button for movie (Roman)
if(isset($_SESSION['user_id'])): ?>
    <button id="favBtn" class="<?php echo $isFavourited ? 'favourited' : ''; ?>" style="width:auto; margin-right:10px;" onclick="toggleFavourite(<?php echo $movie['content_id']; ?>, 'movie', <?php echo $isFavourited ? 'true' : 'false'; ?>, this)"><?php echo $isFavourited ? 'Unfavourite' : 'Mark as Favourite'; ?></button>
<?php endif; ?>
