
<?php
// mark_as_favourite.php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = intval($_SESSION['user_id']);
$content_id = intval($_POST['content_id'] ?? 0);
$content_type = isset($_POST['content_type']) ? $conn->real_escape_string($_POST['content_type']) : '';
$action = isset($_POST['action']) ? $conn->real_escape_string($_POST['action']) : '';

if (!$content_id || !in_array($content_type, ['movie', 'series']) || !in_array($action, ['favourite', 'unfavourite'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

if ($action === 'favourite') {
    $sql = "INSERT IGNORE INTO favourites (user_id, content_id, content_type) VALUES ($user_id, $content_id, '$content_type')";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Favourite added']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
} else {
    $sql = "DELETE FROM favourites WHERE user_id=$user_id AND content_id=$content_id AND content_type='$content_type'";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true, 'message' => 'Favourite removed']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $conn->error]);
    }
}
