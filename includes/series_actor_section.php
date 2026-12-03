
<?php
// $series['seriesID'] is set in series.php
$seriesID = isset($series['seriesID']) ? intval($series['seriesID']) : 0;
$actors = $conn->query("SELECT a.* FROM actors a JOIN seriesactors sa ON a.actorID = sa.actorID WHERE sa.seriesID = $seriesID");
if ($actors && $actors->num_rows > 0): ?>
    <h3>Actors</h3>
    <ul>
    <?php while($a = $actors->fetch_assoc()): ?>
        <li>
            <b><a href="#" onclick="showActorDetails(<?php echo $a['actorID']; ?>, '<?php echo htmlspecialchars(addslashes($a['name'])); ?>', '<?php echo htmlspecialchars(addslashes($a['bio'])); ?>', <?php echo intval($a['birthyear']); ?>); return false;" style="color:#38ef7d; text-decoration:underline; cursor:pointer;"><?php echo htmlspecialchars($a['name']); ?></a></b>
            <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <form method="post" style="display:inline;" onsubmit="return confirm('Delete this actor?');">
                    <input type="hidden" name="delete_actor_id" value="<?php echo $a['actorID']; ?>">
                    <button type="submit" style="background:#e53935; color:#fff; width:auto; font-size:0.9em;">Delete</button>
                </form>
            <?php endif; ?>
        </li>
    <?php endwhile; ?>
    </ul>
    <!-- Actor Details Modal -->
    <div id="actorModal" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center;">
        <div style="background:#fff; color:#222; padding:32px; border-radius:16px; max-width:400px; margin:auto; position:relative;">
            <span id="closeActorModal" style="position:absolute; top:12px; right:18px; font-size:1.5em; cursor:pointer; color:#e53935;">&times;</span>
            <h2 id="actorName"></h2>
            <p><b>Bio:</b> <span id="actorBio"></span></p>
            <p><b>Birth Year:</b> <span id="actorBirthyear"></span></p>
        </div>
    </div>
    <script>
    function showActorDetails(id, name, bio, birthyear) {
        document.getElementById('actorName').textContent = name;
        document.getElementById('actorBio').textContent = bio;
        document.getElementById('actorBirthyear').textContent = birthyear;
        document.getElementById('actorModal').style.display = 'flex';
    }
    document.getElementById('closeActorModal').onclick = function() {
        document.getElementById('actorModal').style.display = 'none';
    };
    window.onclick = function(event) {
        var modal = document.getElementById('actorModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
    </script>
<?php endif; ?>
