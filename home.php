<?php
include 'dbclush.php';
session_start();

$username = $_SESSION['username'];
$query = "SELECT profile_pic, bio FROM userdata WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

$announcement_query = "SELECT * FROM announcements ORDER BY created_at DESC";
$announcement_result = mysqli_query($conn, $announcement_query);
$announcements = mysqli_fetch_all($announcement_result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLUST Home Page</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-transparent">
        <div class="container px-4 px-lg-5">
            <a class="navbar-brand text-white">CLUST</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="MarketPlace.php">Marketplace</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="home.php">Announcement</a></li>
                </ul>
                <form class="d-flex">
                    <a href="logout.php" class="btn btn-outline-light ms-2" onclick="return confirmLogout();">Logout</a>
                </form>
            </div>
        </div>
    </nav>


    <main class="main-content">
        <aside class="sidebar">
            <div class="profile-card">
                <img src="<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'https://cdn-icons-png.flaticon.com/512/149/149071.png'; ?>"
                    alt="Profile Picture">

                <h2 class="profile-name">
                    Hello,
                    <?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Guest'; ?>
                </h2>

                <p class="profile-bio">
                    <?php echo !empty($user['bio']) ? nl2br(htmlspecialchars($user['bio'])) : 'This user has no bio.'; ?>
                </p>

                <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
            </div>
        </aside>

        <section class="announcements">
            <div class="container">
                <h2>Announcements From Cluster Admin</h2>
                <?php if (count($announcements) > 0): ?>
                    <?php foreach ($announcements as $announcement): ?>
                        <div class="announcement-card">
                            <h3 class="announcement-title"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                            <p class="announcement-message"><?php echo nl2br(htmlspecialchars($announcement['text'])); ?></p>
                            <p><small class="nav-link text-white"><?php echo $announcement['created_at']; ?></small></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No announcements available at the moment.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <style>
        body {
            background: linear-gradient(135deg, #2a2a72, #009ffd);
            color: #fff;
            margin: 0;
            padding: 0;
        }

        h2,
        h3 {
            font-weight: 600;
        }

        .btn-outline-light {
            color: #fff;
            border: 2px solid #fff;
            font-weight: 500;
        }

        .btn-outline-light:hover {
            background-color: #fff;
            color: #009ffd;
            border-color: #009ffd;
        }

        .main-content {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding: 0 30px;
        }

        .sidebar {
            width: 300px;
            padding: 15px;
            background-color: rgba(0, 0, 0, 0.4);
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            height: auto;
            max-height: 400px;
            overflow: hidden;
        }

        .profile-card {
            text-align: center;
            background-color: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            height: 100%;
        }

        .profile-card img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .profile-name {
            margin-top: 15px;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .profile-bio {
            font-size: 0.9rem;
            color: #ddd;
            margin-top: 10px;
        }

        .profile-card a {
            margin-top: 15px;
            padding: 8px 16px;
            font-size: 0.9rem;
            background-color: #009ffd;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }

        .profile-card a:hover {
            background-color: #fff;
            color: #009ffd;
            border: 2px solid #009ffd;
        }


        .announcements {
            flex: 1;
            margin-left: 30px;
        }

        .announcement-card {
            background-color: rgba(255, 255, 255, 0.1);
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .announcement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        }

        .announcement-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff;
        }

        .announcement-message {
            font-size: 1rem;
            color: #ccc;
            margin-top: 10px;
        }

        .announcement-card p small {
            font-size: 0.875rem;
            color: #fff;
        }

        .p {
            font-size: 0.875rem;
            color: #fff;
        }

        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
                align-items: center;
                padding: 20px;
            }

            .sidebar {
                width: 100%;
                margin-bottom: 20px;
            }

            .announcements {
                margin-left: 0;
            }
        }
    </style>

    <footer class="text-center py-3">
        <div class="container">
            <p>&copy; CLUST 2024. All rights reserved.</p>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>

</html>