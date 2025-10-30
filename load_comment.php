<?php
include 'db.php';

if (isset($_GET['post_id'])) {
    $post_id = $_GET['post_id'];
    $commentQuery = "SELECT action_text FROM post_actions WHERE post_id = ? AND action_type = 'comment'";
    $stmt = $conn->prepare($commentQuery);
    $stmt->execute([$post_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($comments as $comment) {
        echo "<p>{$comment['action_text']}</p>";
    }
}
?>
