<?php
require_once 'includes/config.php';
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$click_type = isset($_POST['click_type']) ? sanitize_input($_POST['click_type']) : 'other';
$target_id = isset($_POST['target_id']) ? (int)$_POST['target_id'] : null;
$target_url = isset($_POST['target_url']) ? sanitize_input($_POST['target_url']) : '';
$target_title = isset($_POST['target_title']) ? sanitize_input($_POST['target_title']) : '';

// Get visitor ID from session or create new
$visitor_id = isset($_SESSION['visitor_id']) ? $_SESSION['visitor_id'] : get_visitor_id($conn);

if ($visitor_id) {
    $result = track_click($conn, $visitor_id, $click_type, $target_id, $target_url, $target_title);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Click tracked']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to track click']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Visitor ID not found']);
}
?>
