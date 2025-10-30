<?php
include 'dbclush.php';
session_start();

$username = $_SESSION['username'];
$query = "SELECT * FROM userdata WHERE username = '$username'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bio = mysqli_real_escape_string($conn, $_POST['bio']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $new_username = mysqli_real_escape_string($conn, $_POST['username']);

    $email_check_query = "SELECT * FROM userdata WHERE email = '$email' AND username != '$username'";
    $email_check_result = mysqli_query($conn, $email_check_query);

    if (mysqli_num_rows($email_check_result) > 0) {
        echo "This email is already in use by another account.";
        exit;
    }

    if (!empty($_POST['new_password']) && !empty($_POST['confirm_password'])) {
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            echo "Passwords do not match.";
            exit;
        }

        $new_password_hashed = password_hash($new_password, PASSWORD_DEFAULT);
    }

    $update_query = "UPDATE userdata SET bio = '$bio', email = '$email', username = '$new_username' WHERE username = '$username'";

    if (isset($new_password_hashed)) {
        $update_query = "UPDATE userdata SET password = '$new_password_hashed' WHERE username = '$username'";
    }

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $profile_picture = $_FILES['profile_pic']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($profile_picture);

        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $valid_extensions = array("jpg", "jpeg", "png", "gif");

        if (in_array($imageFileType, $valid_extensions)) {

            if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
                $update_picture_query = "UPDATE userdata SET profile_pic = '$target_file' WHERE username = '$username'";
                mysqli_query($conn, $update_picture_query);
            } else {
                echo "Error uploading image.";
                exit;
            }
        } else {
            echo "Only image files (jpg, jpeg, png, gif) are allowed.";
            exit;
        }
    }

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['username'] = $new_username;
        echo "Profile updated successfully!";
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-12">
                <div class="card shadow-lg rounded-4">
                    <div class="card-header text-center bg-primary text-white">
                        <h3><i class="fas fa-user-edit"></i> Edit Your Profile</h3>
                    </div>

                    <a href="home.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Home</a>

                    <div class="card-body p-4">
                        <form method="POST" action="edit_profile.php" enctype="multipart/form-data">
                            <div class="mb-3 text-center">
                                <label for="profile_picture" class="form-label">Profile Picture</label><br>
                                <input type="file" class="form-control" id="profile_picture" name="profile_pic"
                                    accept="image/*">
                                <small class="text-muted">Upload a new profile picture (optional).</small>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" id="username" name="username"
                                    value="<?php echo $user['username']; ?>"
                                    placeholder="Leave blank to keep current username">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="<?php echo $user['email']; ?>"
                                    placeholder="Leave blank to keep current email">
                            </div>

                            <div class="mb-3">
                                <label for="bio" class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="4"
                                    placeholder="Write a short bio (optional)"><?php echo $user['bio']; ?></textarea>
                            </div>

                            <h5 class="mb-3">Change Password (optional)</h5>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password"
                                    placeholder="Leave blank to keep current password">
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="confirm_password" placeholder="Leave blank to keep current password">
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<style>
    body {
        background-color: #f4f7fc;
        font-family: 'Arial', sans-serif;
    }

    .card {
        border-radius: 15px;
    }

    .card-header {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        padding: 15px;
    }

    .card-body {
        padding: 25px;
    }

    .form-label {
        font-weight: bold;
    }

    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }

    .text-muted {
        font-size: 0.875rem;
    }

    .text-center img {
        max-width: 100px;
        height: auto;
        border-radius: 50%;
        margin-bottom: 20px;
    }

    input[type="file"] {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 10px;
    }

    @media (max-width: 767px) {
        .container {
            padding: 15px;
        }
    }
</style>