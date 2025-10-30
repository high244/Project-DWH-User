<?php
$conn = mysqli_connect("localhost", "root", "", "clush");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$product_name = $_POST['product_name'];
$product_description = $_POST['product_description'];
$product_price = $_POST['product_price'];
$product_image = $_FILES['product_image'];

// Handle file upload (e.g., move to a specific directory)
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["product_image"]["name"]);
move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file);

// Insert the product into the database
$sql = "INSERT INTO products (name, description, price, image_path) VALUES ('$product_name', '$product_description', '$product_price', '$target_file')";
if (mysqli_query($conn, $sql)) {
    echo "Product added successfully";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>
    <form action="process_product.php" method="post" enctype="multipart/form-data">
        <label for="product_name">Product Name:</label>
        <input type="text" id="product_name" name="product_name"><br><br>

        <label for="product_description">Product Description:</label>
        <textarea id="product_description" name="product_description"></textarea><br><br>

        <label for="product_price">Product Price:</label>
        <input type="number" id="product_price" name="product_price"><br><br>

        <label for="product_image">Product Image:</label>
        <input type="file" id="product_image" name="product_image"><br><br>

        <input type="submit" value="Add Product">
    </form>
</body>
</html>

