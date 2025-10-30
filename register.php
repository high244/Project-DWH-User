<?php
include 'dbclush.php';

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";
$toastClass = "";
$inputClass = "form-control";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $checkEmailStmt = $conn->prepare("SELECT email FROM userdata WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $checkEmailStmt->store_result();

    if ($checkEmailStmt->num_rows > 0) {
        $message = "<span class='text-danger'>Email already exists, please choose another email.</span>";
        $toastClass = "bg-danger";
        $inputClass = "form-control is-invalid";
    } else {
        $stmt = $conn->prepare("INSERT INTO userdata (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            $message = "<span class='text-success'>You have been registered!</span>";
            $toastClass = "bg-success";
            header("Location: login.php");
            exit;
        } else {
            $message = "<span class='text-danger'>Error: " . $stmt->error . "</span>";
            $toastClass = "bg-danger";
        }

        $stmt->close();
    }

    $checkEmailStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>Registration</title>
    <style>
        .is-invalid {
            border-color: #dc3545;
        }
        .text-danger {
            color: #dc3545;
        }
        .text-success {
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <img src="https://ugm.ac.id/wp-content/uploads/2024/06/perumahan-1.jpg" alt="Welcome Image"
                class="welcome-image">
        </div>
        <div class="right">
            <div class="form-container">
                <?php if ($message): ?>
                    <div class="toast align-items-center text-white <?php echo $toastClass; ?> border-0" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <?php echo $message; ?>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                <h1>Let's Sign You Up !</h1>
                <p>Please enter your information.</p>
                <form method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">User Name</label>
                        <input type="text" class="<?php echo $inputClass; ?>" id="username" name="username"
                            placeholder="Enter your username" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">E-Mail</label>
                        <input type="email" class="<?php echo $inputClass; ?>" id="email" name="email"
                            placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="<?php echo $inputClass; ?>" id="password" name="password"
                            placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="login-btn">Create Your Account</button>
                </form>
                <p class="signup-link">
                    Have an Account? <a href="login.php" class="text-decoration-none">Login</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
