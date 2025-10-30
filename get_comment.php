<?php
include 'db.php';  // Memasukkan file koneksi database

// Cek apakah 'post_id' ada di parameter GET
if (isset($_GET['post_id'])) {
    $post_id = (int)$_GET['post_id'];  // Mengambil nilai post_id dan memastikan itu adalah integer

    // Query untuk mengambil komentar berdasarkan post_id
    $query = "SELECT comments.comment_text, users.username 
              FROM comments
              JOIN users ON comments.user_id = users.id 
              WHERE comments.post_id = :post_id";

    // Menyiapkan dan mengeksekusi query
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt->execute();

    // Mengambil hasil komentar
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Mengatur header agar response adalah JSON
    header('Content-Type: application/json');

    // Mengembalikan hasil sebagai JSON
    echo json_encode(['comments' => $comments]);
} else {
    // Jika 'post_id' tidak ditemukan, kembalikan pesan error
    echo json_encode(['error' => 'post_id parameter is missing.']);
}
?>

