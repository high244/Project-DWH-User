<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $userId = $_GET['id'];

    try {
        $sql = "DELETE FROM userdata WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $userId, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header('Location: manage_users.php?message=Resident+deleted+successfully');
            exit();
        } else {
            header('Location: manage_users.php?error=Failed+to+remove+user');
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: manage_users.php?error=No+user+ID+specified');
    exit();
}
?>