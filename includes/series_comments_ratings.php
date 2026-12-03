<?php
// Comments & Ratings for series
?>
<h3>Comments & Ratings</h3>
<?php if(isset($_SESSION['user_id'])): ?>
<form method="post">
    <textarea name="comment" placeholder="Leave a comment..."></textarea>
    <label style="display:block; margin-top:10px;">Rating:
        <span id="starRating">
            <?php for($i=1; $i<=5; $i++): ?>
                <span class="star" data-value="<?php echo $i; ?>" style="font-size:1.5em; cursor:pointer; color:#bbb;">&#9733;</span>
            <?php endfor; ?>
        </span>
        <input type="hidden" name="rating" id="ratingInput">
    </label>
    <button type="submit">Submit</button>
</form>
<script>
// Star rating JS
const stars = document.querySelectorAll('.star');
const ratingInput = document.getElementById('ratingInput');
stars.forEach(star => {
    star.addEventListener('click', function() {
        const val = this.getAttribute('data-value');
        ratingInput.value = val;
        stars.forEach(s => s.style.color = '#bbb');
        for(let i=0; i<val; i++) stars[i].style.color = '#38ef7d';
    });
});
</script>
<?php else: ?>
    <p><a href="login.php">Login</a> to leave a comment and rating.</p>
<?php endif; ?>
