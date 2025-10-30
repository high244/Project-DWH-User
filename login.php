<?php
include 'dbclush.php';

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    $stmt = $conn->prepare("SELECT username, password, status FROM userdata WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_username, $db_password, $db_status);
        $stmt->fetch();

        if ($password === $db_password) {
            $message = "Login successful";
            $toastClass = "bg-success";

            session_start();
            $_SESSION['username'] = $db_username;
            $_SESSION['email'] = $email;
            $_SESSION['status'] = $db_status;

            if ($email === 'admin_cluster@gmail.com' && $password === '12345') {
                session_start();
                $_SESSION['email'] = $email;
                header("Location: Pages/index.php");  // Redirect to admin.php if admin login
                exit();
            }else {
                header("Location: about.php");
            }
            exit();
        } else {
            $message = "Incorrect password";
            $toastClass = "bg-danger";
        }
    } else {
        $message = "Sorry, your email was not found in our database!";
        $toastClass = "bg-warning";
    }

    $stmt->close();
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
    <title>Login Page</title>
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
                <h1>Hello, Residents!</h1>
                <p>Please enter your email and password.</p>
                <form action="" method="post">
                    <label for="email">E-Mail</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    <button type="submit" class="login-btn">Login</button>
                </form>

                <p class="signup-link">Don't have an account? <a href="./register.php">Sign Up Now!</a></p>
            </div>
        </div>
    </div>
    <script>
        var toastElList = [].slice.call(document.querySelectorAll('.toast'))
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl, { delay: 3000 });
        });
        toastList.forEach(toast => toast.show());
    </script>
</body>

</html>