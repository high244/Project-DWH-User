<?php
require_once 'db_connection.php';

$announcementId = $_GET['id'] ?? null;
$successMessage = null;

if ($announcementId) {
    try {
        $query = "DELETE FROM announcements WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $announcementId, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: manage_information.php?success=delete");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
