<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Please login to like designs.']);
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['dress_id'])) {
    $dress_id = (int)$_POST['dress_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if like exists
    $stmt = $pdo->prepare("SELECT * FROM likes WHERE user_id = ? AND dress_id = ?");
    $stmt->execute([$user_id, $dress_id]);
    
    if($stmt->rowCount() > 0) {
        // Un-like
        $stmt_delete = $pdo->prepare("DELETE FROM likes WHERE user_id = ? AND dress_id = ?");
        $stmt_delete->execute([$user_id, $dress_id]);
        
        $pdo->query("UPDATE dresses SET likes = likes - 1 WHERE id = $dress_id AND likes > 0");
        
        $action = 'unliked';
    } else {
        // Like
        $stmt_insert = $pdo->prepare("INSERT INTO likes (user_id, dress_id) VALUES (?, ?)");
        $stmt_insert->execute([$user_id, $dress_id]);
        
        $pdo->query("UPDATE dresses SET likes = likes + 1 WHERE id = $dress_id");
        
        $action = 'liked';
    }
    
    // Get updated count
    $stmt_count = $pdo->prepare("SELECT likes FROM dresses WHERE id = ?");
    $stmt_count->execute([$dress_id]);
    $new_count = $stmt_count->fetchColumn();
    
    echo json_encode(['status' => 'success', 'action' => $action, 'likes' => $new_count]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
