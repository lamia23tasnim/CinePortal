// js/watchlist.js
function toggleWatchlist(contentId, contentType, isWatchlisted, btn) {
    const action = isWatchlisted ? 'unwatchlist' : 'watchlist';
    fetch('../includes/add_to_watchlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `content_id=${contentId}&content_type=${contentType}&action=${action}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('watchlisted');
            btn.textContent = isWatchlisted ? 'Add to Watchlist' : 'Remove from Watchlist';
            btn.onclick = () => toggleWatchlist(contentId, contentType, !isWatchlisted, btn);
        } else {
            alert(data.message || 'Action failed');
        }
    });
}
