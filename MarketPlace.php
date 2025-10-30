<?php
session_start();

if (isset($_GET['add'])) {
    $productId = $_GET['add'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (!in_array($productId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $productId;
    }

    echo "<script type='text/javascript'>alert('Product has been added to the cart');</script>";
}

$productsConn = mysqli_connect("localhost", "root", "", "clush");
if (!$productsConn) {
    die("Products Database connection failed: " . mysqli_connect_error());
}

$productsSql = "SELECT id, product_name, product_description, product_price, product_image, seller_name, seller_phone, seller_accountnum FROM products";
$productsResult = mysqli_query($productsConn, $productsSql);

$products = [];
if (mysqli_num_rows($productsResult) > 0) {
    $products = mysqli_fetch_all($productsResult, MYSQLI_ASSOC);
}

mysqli_close($productsConn);

$marketplaceConn = mysqli_connect("localhost", "root", "", "marketplace");
if (!$marketplaceConn) {
    die("Marketplace Database connection failed: " . mysqli_connect_error());
}

$marketplaceSql = "SELECT product_id, name, description, price, image_url FROM products";
$marketplaceResult = mysqli_query($marketplaceConn, $marketplaceSql);

$marketplaceProducts = [];
if (mysqli_num_rows($marketplaceResult) > 0) {
    $marketplaceProducts = mysqli_fetch_all($marketplaceResult, MYSQLI_ASSOC);
}

mysqli_close($marketplaceConn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Marketplace</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
</head>

<body>
    <!-- Navigation -->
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
                <h1 class="display-4 fw-bolder">Welcome to the Marketplace</h1>
                <h4>Where the finds suit yours.</h4>
                <a href="products.php" class="btn btn-light btn-lg mt-3">Manage My Products</a>
            </div>
        </div>
    </header>

    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
                <?php
                foreach ($products as $product) {
                    echo '<div class="col">';
                    echo '<div class="card h-100">';
                    echo '<img class="card-img-top" src="' . $product['product_image'] . '" alt="' . $product['product_name'] . '" style="height: 150px; object-fit: contain;">';
                    echo '<div class="card-body p-4">';
                    echo '<div class="text-center">';
                    echo '<h5 class="fw-bolder">' . $product['product_name'] . '</h5>';
                    echo 'Rp ' . number_format($product['product_price'], 2);
                    echo '<p class="text-muted">' . $product['product_description'] . '</p>';
                    echo '<p><strong>Seller:</strong> ' . $product['seller_name'] . '</p>';
                    echo '<p><strong>Phone:</strong> ' . $product['seller_phone'] . '</p>';
                    echo '<p><strong>Account Number:</strong> ' . $product['seller_accountnum'] . '</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="card-footer p-4 pt-0 border-top-0 bg-transparent">';
                    echo '<div class="text-center">';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                

                foreach ($marketplaceProducts as $product) {
                    echo '<div class="col">';
                    echo '<div class="card h-100">';
                    echo '<img class="card-img-top" src="' . $product['image_url'] . '" alt="' . $product['name'] . '" style="height: 150px; object-fit: contain;">';
                    echo '<div class="card-body p-4">';
                    echo '<div class="text-center">';
                    echo '<h5 class="fw-bolder">' . $product['name'] . '</h5>';
                    echo 'Rp ' . number_format($product['price'], 2);
                    echo '<p class="text-muted">' . $product['description'] . '</p>';
                    echo '<p><strong>Seller:</strong> ' . $product['seller_name'] . '</p>';
                    echo '<p><strong>Phone:</strong> ' . $product['seller_phone'] . '</p>';
                    echo '<p><strong>Account Number:</strong> ' . $product['seller_accountnum'] . '</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="card-footer p-4 pt-0 border-top-0 bg-transparent">';
                    echo '<div class="text-center">';
                    echo '<a href="marketplace.php?add=' . $product['product_id'] . '" class="btn btn-success mb-2">Add to Cart</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                
                ?>
            </div>
        </div>
    </section>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>

</html>