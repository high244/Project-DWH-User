<?php
require_once 'db.php';

if (isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];

    $pdo->beginTransaction();

    try {
        $deleteReviewsQuery = "DELETE FROM reviews WHERE product_id = :product_id";
        $stmt = $pdo->prepare($deleteReviewsQuery);
        $stmt->bindParam(':product_id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();

        $deleteOrderItemsQuery = "DELETE FROM order_items WHERE product_id = :product_id";
        $stmt = $pdo->prepare($deleteOrderItemsQuery);
        $stmt->bindParam(':product_id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();

        $deleteProductQuery = "DELETE FROM products WHERE product_id = :product_id";
        $stmt = $pdo->prepare($deleteProductQuery);
        $stmt->bindParam(':product_id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();

        $pdo->commit();
        header("Location: manage_marketplaces.php?status=success");
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('Failed to delete the product: " . $e->getMessage() . "');</script>";
    }
}

$query = "SELECT product_id, name, description, price, created_at, status FROM products";
$stmt = $pdo->prepare($query);
$stmt->execute();
$marketplaces = $stmt->fetchAll(PDO::FETCH_ASSOC);


$searchTerm = isset($_POST['search_term']) ? $_POST['search_term'] : '';

$query = "SELECT product_id, name, description, price, created_at, status FROM products";

if ($searchTerm) {
    $query .= " WHERE name LIKE :searchTerm OR description LIKE :searchTerm";
}

$stmt = $pdo->prepare($query);

if ($searchTerm) {
    $stmt->bindValue(':searchTerm', '%' . $searchTerm . '%');
}

$stmt->execute();
$marketplaces = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Cluster Residential Management</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                </div>
                <div class="sidebar-brand-text mx-3">Admin Control Panel</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Admin Menu
            </div>

            <li class="nav-item">
                <a class="nav-link" href="post_announcements.php" aria-expanded="true"
                    aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Post Announcements</span>
                </a>
            </li>

            <!-- Nav Item - Utilities Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link" href="manage_users.php" aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Manage Users</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="manage_marketplaces.php" aria-expanded="true"
                    aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span class="font-weight-bold">Manage Marketplaces</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="manage_information.php" aria-expanded="true"
                    aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-wrench"></i>
                    <span>Manage Announcements</span>
                </a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Denaify</span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <style>
                    .table-wrapper {
                        margin-top: 20px;
                        border-radius: 8px;
                        overflow: hidden;
                        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
                    }

                    #marketplace-table {
                        width: 100%;
                        border-collapse: collapse;
                    }

                    #marketplace-table thead {
                        background-color: #4e73df;
                        color: white;
                        font-weight: bold;
                    }

                    #marketplace-table th,
                    #marketplace-table td {
                        padding: 12px 15px;
                        text-align: left;
                        border-bottom: 1px solid #ddd;
                    }

                    #marketplace-table tbody tr:hover {
                        background-color: #f1f1f1;
                    }

                    .delete-btn {
                        background-color: #e74a3b;
                        color: white;
                        border: none;
                        padding: 6px 12px;
                        border-radius: 4px;
                        cursor: pointer;
                        transition: background-color 0.3s ease;
                    }

                    .delete-btn:hover {
                        background-color: #c0392b;
                    }

                    .search-input {
                        width: 100%;
                        padding: 10px;
                        font-size: 16px;
                        border: 1px solid #ddd;
                        border-radius: 4px;
                        margin-bottom: 20px;
                    }
                </style>
                </head>

                <div class="container-fluid">
                    <header>
                        <form method="POST" action="manage_marketplaces.php">
                            <input type="text" name="search_term"
                                value="<?php echo isset($searchTerm) ? htmlspecialchars($searchTerm) : ''; ?>"
                                placeholder="Search marketplaces..." class="search-input">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </form>
                    </header>

                    <main class="table-wrapper">
                        <table id="marketplace-table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Description</th>
                                    <th>Date Posted</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($marketplaces as $marketplace): ?>
                                    <tr class="table-row">
                                        <td><?php echo htmlspecialchars($marketplace['name']); ?></td>
                                        <td><?php echo htmlspecialchars($marketplace['description']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($marketplace['created_at'])); ?></td>
                                        <td><?php echo 'Rp ' . number_format($marketplace['price'], 0, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($marketplace['status']); ?></td>
                                        <td>
                                            <!-- Delete Form -->
                                            <form method="POST" action="manage_marketplaces.php"
                                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                                <input type="hidden" name="delete_id"
                                                    value="<?php echo $marketplace['product_id']; ?>">
                                                <button type="submit" class="delete-btn">
                                                    <i class="fa fa-trash"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </main>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Are you sure?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="../login.php">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; CLUST ADMIN 2024</span>
            </div>
        </div>
    </footer>


    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>