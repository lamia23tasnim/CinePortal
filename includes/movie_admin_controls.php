<?php
// Admin controls for movie
if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
<form method="post" onsubmit="return confirm('Are you sure you want to delete this movie/series?');">
    <button type="submit" name="delete_movie" style="background:#e53935; color:#fff; width:auto;">Delete Movie/Series</button>
</form>
<?php endif; ?>
