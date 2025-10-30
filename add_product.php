<?php
$conn = mysqli_connect("localhost", "root", "", "clush");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_price = (float) $_POST['product_price'];
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $seller_name = mysqli_real_escape_string($conn, $_POST['seller_name']);
    $seller_phone = mysqli_real_escape_string($conn, $_POST['seller_phone']);
    $seller_accountnum = mysqli_real_escape_string($conn, $_POST['seller_accountnum']);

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


    if ($_FILES["product_image"]["size"] > 500000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $sql = "INSERT INTO products (product_name, product_price, product_description, product_image, seller_name, seller_phone, seller_accountnum) 
                    VALUES ('$product_name', '$product_price', '$product_description', '$target_file', '$seller_name', '$seller_phone', '$seller_accountnum')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Product added successfully!'); window.location.href='products.php';</script>";
                exit();
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Add Product</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content {
            flex: 1;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding-top: 40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }

        input[type="file"] {
            padding: 5px;
        }

        .form-group input[type="submit"] {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
            background-color: #28a745;
            color: #fff;
            cursor: pointer;
        }

        .form-group input[type="submit"]:hover {
            background-color: #218838;
        }

        nav {
            width: 100%;
            padding: 0 15px;
        }

        footer {
            width: 100%;
            padding: 20px 0;
            background-color: #343a40;
            color: white;
            text-align: center;
            margin-top: auto;
        }
    </style>
</head>

<body>
    <div class="content">
        <div class="container">
            <h1>Add Your Product</h1>
            <form action="add_product.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="seller_name">Seller Name:</label>
                    <input type="text" id="seller_name" name="seller_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="seller_phone">Seller Phone:</label>
                    <input type="text" id="seller_phone" name="seller_phone" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="seller_accountnum">Seller Account Number:</label>
                    <input type="text" id="seller_accountnum" name="seller_accountnum" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="product_name">Product Name:</label>
                    <input type="text" id="product_name" name="product_name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="product_price">Product Price:</label>
                    <input type="number" id="product_price" name="product_price" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="product_description">Product Description:</label>
                    <textarea id="product_description" name="product_description" class="form-control" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <label for="product_image">Product Image:</label>
                    <input type="file" id="product_image" name="product_image" class="form-control" required>
                </div>

                <div class="form-group">
                    <input type="submit" value="Add Product" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>

    <!-- Footer-->
    <footer>
        <p class="m-0 text-center text-white">Copyright &copy; CLUST 2024 All Rights Reserved</p>
    </footer>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>

</html>
