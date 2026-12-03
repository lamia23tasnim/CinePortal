<?php
// Admin controls for series
if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
<form method="post" onsubmit="return confirm('Are you sure you want to delete this series?');">
    <button type="submit" name="delete_series" style="background:#e53935; color:#fff; width:auto;">Delete Series</button>
</form>
<?php endif; ?>
