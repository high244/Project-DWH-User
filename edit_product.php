<?php
$conn = mysqli_connect("localhost", "root", "", "clush");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_GET['id'])) {
    $productId = $_GET['id'];

    $sql = "SELECT product_name, product_price, product_description, product_image, seller_name, seller_phone, seller_accountnum FROM products WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "Product not found.";
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $product_price = (float) $_POST['product_price'];
        $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
        $seller_name = mysqli_real_escape_string($conn, $_POST['seller_name']);
        $seller_phone = mysqli_real_escape_string($conn, $_POST['seller_phone']);
        $seller_accountnum = mysqli_real_escape_string($conn, $_POST['seller_accountnum']);

        $updateImage = "";
        if (!empty($_FILES["product_image"]["name"])) {
            $target_dir = "uploads/";
            $target_file = $target_dir . basename($_FILES["product_image"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if (isset($_FILES["product_image"]["name"])) {
                $check = getimagesize($_FILES["product_image"]["tmp_name"]);
                if ($check !== false) {
                    $uploadOk = 1;
                } else {
                    echo "File is not an image.";
                    $uploadOk = 0;
                }
            }

            if ($uploadOk == 1 && move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                $updateImage = ", product_image = '$target_file'";
            }
        }

        $updateSql = "UPDATE products SET product_name = '$product_name', product_price = '$product_price', product_description = '$product_description', seller_name = '$seller_name', seller_phone = '$seller_phone', seller_accountnum = '$seller_accountnum' $updateImage WHERE id = $productId";

        if (mysqli_query($conn, $updateSql)) {
            echo "<script>alert('Product updated successfully!'); window.location.href='products.php';</script>";
            exit();
        } else {
            echo "Error updating product: " . mysqli_error($conn);
        }
    }

    mysqli_close($conn);
} else {
    echo "Product ID not specified.";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .content {
            flex-grow: 1;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 1.5rem 0;
            text-align: center;
            width: 100%;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container mt-5">
            <h2>Edit Product</h2>
            <form action="edit_product.php?id=<?php echo $productId; ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo $product['product_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="product_price" class="form-label">Product Price</label>
                    <input type="number" class="form-control" id="product_price" name="product_price" value="<?php echo $product['product_price']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="product_description" class="form-label">Product Description</label>
                    <textarea class="form-control" id="product_description" name="product_description" rows="4" required><?php echo $product['product_description']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="seller_name" class="form-label">Seller Name</label>
                    <input type="text" class="form-control" id="seller_name" name="seller_name" value="<?php echo $product['seller_name']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="seller_phone" class="form-label">Seller Phone</label>
                    <input type="text" class="form-control" id="seller_phone" name="seller_phone" value="<?php echo $product['seller_phone']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="seller_accountnum" class="form-label">Seller Account Number</label>
                    <input type="text" class="form-control" id="seller_accountnum" name="seller_accountnum" value="<?php echo $product['seller_accountnum']; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="product_image" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="product_image" name="product_image">
                    <small class="form-text text-muted">Leave empty if you do not want to change the image.</small>
                    <br>
                    <img src="<?php echo $product['product_image']; ?>" alt="Current Image" style="width: 150px; height: auto;">
                </div>

                <button type="submit" class="btn btn-primary">Update Product</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; CLUST 2024 All Rights Reserved</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
