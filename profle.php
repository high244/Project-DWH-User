<?php
session_start();
include '../database/db_connect.php'; // Include database connection file

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch existing profile data if available
$sql = "SELECT * FROM user_profiles WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $ownership = $_POST['ownership'] ?? '';
    $profile_picture = $_FILES['profile_picture']['name'] ?? '';

    // Handle profile picture upload
    if (!empty($profile_picture)) {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file);
    } else {
        $target_file = $profile['profile_picture'] ?? null;
    }

    // Insert or update profile data
    if ($profile) {
        // Update existing profile
        $sql = "UPDATE user_profiles 
                SET address = ?, phone = ?, gender = ?, ownership = ?, profile_picture = ?, updated_at = NOW() 
                WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $address, $phone, $gender, $ownership, $target_file, $user_id);
    } else {
        // Insert new profile
        $sql = "INSERT INTO user_profiles (user_id, address, phone, gender, ownership, profile_picture) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssss", $user_id, $address, $phone, $gender, $ownership, $target_file);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Profile saved successfully!');</script>";
        header("Refresh:0");
    } else {
        echo "<script>alert('Error saving profile.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Your existing styles here */
    </style>
</head>
<body>
<div class="container-xl px-4 mt-4">
    <div class="row">
        <div class="col-xl-4">
            <!-- Profile picture card-->
            <div class="card mb-4 mb-xl-0">
                <div class="card-header">Profile Picture</div>
                <div class="card-body text-center">
                    <img class="img-account-profile rounded-circle mb-2" src="<?= $profile['profile_picture'] ?? 'http://bootdey.com/img/Content/avatar/avatar1.png'; ?>" alt="">
                    <div class="small font-italic text-muted mb-4">JPG or PNG no larger than 5 MB</div>
                </div>
            </div>
        </div>
        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">Account Details</div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="small mb-1" for="address">Address</label>
                            <input class="form-control" id="address" name="address" type="text" value="<?= $profile['address'] ?? ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="phone">Phone Number</label>
                            <input class="form-control" id="phone" name="phone" type="text" value="<?= $profile['phone'] ?? ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="gender">Gender</label>
                            <select class="form-select" id="gender" name="gender">
                                <option value="Male" <?= (isset($profile['gender']) && $profile['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?= (isset($profile['gender']) && $profile['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?= (isset($profile['gender']) && $profile['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="ownership">Ownership</label>
                            <select class="form-select" id="ownership" name="ownership">
                                <option value="Owner" <?= (isset($profile['ownership']) && $profile['ownership'] === 'Owner') ? 'selected' : ''; ?>>Owner</option>
                                <option value="Lessee" <?= (isset($profile['ownership']) && $profile['ownership'] === 'Lessee') ? 'selected' : ''; ?>>Lessee</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small mb-1" for="profile_picture">Profile Picture</label>
                            <input class="form-control" id="profile_picture" name="profile_picture" type="file">
                        </div>
                        <button class="btn btn-primary" type="submit">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
