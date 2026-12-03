
<?php
// add_to_watchlist.php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$content_id = isset($_POST['content_id']) ? intval($_POST['content_id']) : 0;
$content_type = isset($_POST['content_type']) ? $_POST['content_type'] : '';
$action = isset($_POST['action']) ? $_POST['action'] : '';

$valid_types = ['movie', 'series'];
$valid_actions = ['watchlist', 'unwatchlist'];

if (!$content_id || !in_array($content_type, $valid_types) || !in_array($action, $valid_actions)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$content_type_esc = $conn->real_escape_string($content_type);

if ($action === 'watchlist') {
    $sql = "INSERT IGNORE INTO watchlist (user_id, content_id, content_type) VALUES ($user_id, $content_id, '$content_type_esc')";
    $result = $conn->query($sql);
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Watchlist added']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} else {
    $sql = "DELETE FROM watchlist WHERE user_id=$user_id AND content_id=$content_id AND content_type='$content_type_esc'";
    $result = $conn->query($sql);
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Watchlist removed']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
}
