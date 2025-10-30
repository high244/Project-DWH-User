<?php
require_once 'db.php';

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM products WHERE product_id = :product_id";
    $delete_stmt = $pdo->prepare($delete_query);
    $delete_stmt->bindParam(':product_id', $delete_id, PDO::PARAM_INT);

    if ($delete_stmt->execute()) {
        header("Location: manage_marketplaces.php");
        exit();
    } else {
        echo "Error deleting product. Please try again.";
    }
} else {
    header("Location: manage_marketplaces.php");
    exit();
}
?>
