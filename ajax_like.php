<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

if ($post_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid post ID']);
    exit;
}

// Check if post exists
$check_sql = "SELECT id FROM posts WHERE id = ? AND status = 'published' LIMIT 1";
$check_stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($check_stmt, "i", $post_id);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);

if (mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Post not found']);
    exit;
}

// Get user ID if logged in
$user_id = is_user_logged_in() ? $_SESSION['user_id'] : null;

// Toggle like
$result = toggle_like($conn, $post_id, $user_id);

if ($result['success']) {
    $like_count = get_like_count($conn, $post_id);
    echo json_encode([
        'success' => true,
        'liked' => $result['liked'],
        'like_count' => $like_count,
        'message' => $result['message']
    ]);
} else {
    echo json_encode($result);
}
?>
