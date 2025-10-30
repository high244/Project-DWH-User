<?php
include 'db.php';

// Tangkap data dari permintaan (AJAX)
$post_id = $_POST['post_id'];
$user_id = $_POST['user_id'];
$action_type = $_POST['action_type'];
$action_text = $_POST['action_text'] ?? null;

// Simpan aksi ke database
$query = "INSERT INTO post_actions (post_id, user_id, action_type, action_text) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->execute([$post_id, $user_id, $action_type, $action_text]);

echo json_encode(["status" => "success"]);
?>
