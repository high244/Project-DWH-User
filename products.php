<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>MANAGE MY PRODUCTS</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        .create-product-button {
            text-align: center;
            margin-top: 20px;
        }


        .product-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }


        .product-item {
            display: flex;
            align-items: flex-start;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
            transition: background-color 0.3s ease;
        }


        .product-item:hover {
            background-color: #f1f1f1;
        }

        .product-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            margin-right: 20px;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .product-price {
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .product-description {
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 15px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
        }

        .product-actions .btn {
            padding: 8px 15px;
        }

        footer {
            background-color: #333;
            color: #fff;
        }
    </style>
</head>

<body>
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand text-dark">CLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link text-dark" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="MarketPlace.php">Marketplace</a></li>
                    <li class="nav-item"><a class="nav-link text-dark" href="home.php">Announcement</a></li>
                </ul>
                <form class="d-flex">
                    <a href="logout.php" class="btn btn-outline-dark ms-2" onclick="return confirmLogout();">Logout</a>
                </form>
            </div>
        </div>
    </nav>

    <header class="bg-dark py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="text-center text-white">
                <h1 class="display-4 fw-bolder">Manage My Products</h1>
                <h4>Here, We listed all your products.</h4>
            </div>
        </div>
    </header>

    <!-- Add Product Button -->
    <div class="create-product-button">
        <h4>Add More Products?</h4>
        <a href="add_product.php" class="btn btn-primary">Post Your Product Here</a>
    </div>

    <!-- Product List Section -->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <ul class="product-list">
                <?php
                $conn = mysqli_connect("localhost", "root", "", "clush");

                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                $sql = "SELECT id, product_name, product_price, product_description, product_image, seller_name, seller_phone, seller_accountnum FROM products";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $productId = $row['id'];
                        $productName = $row['product_name'];
                        $productPrice = $row['product_price'];
                        $productDescription = $row['product_description'];
                        $productImage = $row['product_image'];
                        $sellerName = $row['seller_name'];
                        $phoneNumber = $row['seller_phone'];
                        $accountNumber = $row['seller_accountnum'];
                        
                        echo '<li class="product-item">';
                        echo '<img class="product-image" src="' . htmlspecialchars($productImage) . '" alt="' . htmlspecialchars($productName) . '">';
                        echo '<div class="product-details">';
                        echo '<div class="product-name">' . htmlspecialchars($productName) . '</div>';
                        echo '<div class="product-price">Rp ' . number_format($productPrice, 2) . '</div>';
                        echo '<div class="product-description">' . htmlspecialchars($productDescription) . '</div>';
                        echo '<div class="seller-info">';
                        echo '<strong>Seller Name:</strong> ' . htmlspecialchars($sellerName) . '<br>';
                        echo '<strong>Phone:</strong> ' . htmlspecialchars($phoneNumber) . '<br>';
                        echo '<strong>Account:</strong> ' . htmlspecialchars($accountNumber) . '<br>';
                        echo '</div>';
                        echo '</div>';
                        echo '<div class="product-actions">';
                        echo '<a href="edit_product.php?id=' . $productId . '" class="btn btn-primary mb-2">Edit</a>';
                        echo '<button type="button" class="btn btn-danger mb-2" onclick="deleteConfirmation(' . $productId . ')">Delete</button>';
                        echo '</div>';
                        echo '</li>';
                    }
                } else {
                    echo '<p>No products found.</p>';
                }

                mysqli_close($conn);
                ?>
            </ul>
        </div>
    </section>

    <script>
        function deleteConfirmation(productId) {
            const confirmation = confirm("Are you sure you want to delete this product?");
            if (confirmation) {
                window.location.href = "delete_product.php?id=" + productId;
            }
        }
    </script>

    <!-- Footer-->
    <footer class="py-5 bg-dark">
        <div class="container">
            <p class="m-0 text-center text-white">Copyright &copy; CLUST 2024. All Rights Reserved</p>
        </div>
    </footer>

    <script>
        function confirmLogout() {
            var confirmed = confirm("Are you sure you want to logout?");
            if (confirmed) {
                window.location.href = "logout.php";
            }
            return false;
        }
    </script>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>

</html>