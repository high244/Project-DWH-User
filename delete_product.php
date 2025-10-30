<?php
if (isset($_GET['id'])) {
    $conn = mysqli_connect("localhost", "root", "", "clush");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $productId = $_GET['id'];

    $sql = "SELECT product_image, product_description FROM products WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $productImage = $row['product_image'];
        $productDescription = $row['product_description'];

        $deleteSql = "DELETE FROM products WHERE id = $productId";
        if (mysqli_query($conn, $deleteSql)) {
            if (file_exists($productImage)) {
                unlink($productImage);
            }

            echo "<script>alert('Product deleted successfully!'); window.location.href='products.php';</script>";
            exit();
        } else {
            echo "Error deleting product: " . mysqli_error($conn);
        }
    } else {
        echo "Product not found.";
    }

    mysqli_close($conn);
} else {
    echo "Product ID not specified.";
}
?>