// js/favourite.js
function toggleFavourite(contentId, contentType, isFavourited, btn) {
    const action = isFavourited ? 'unfavourite' : 'favourite';
    fetch('../includes/mark_as_favourite.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `content_id=${contentId}&content_type=${contentType}&action=${action}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            btn.classList.toggle('favourited');
            btn.textContent = isFavourited ? 'Mark as Favourite' : 'Unfavourite';
            btn.onclick = () => toggleFavourite(contentId, contentType, !isFavourited, btn);
        } else {
            alert(data.message || 'Action failed');
        }
    });
}
