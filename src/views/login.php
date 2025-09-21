<?php
session_start();

// Include database configuration
require_once '../config/database.php';

// Check if the user is already logged in, redirect to index if true
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$username = "";
$password = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "education-website";
    $conn = mysqli_connect($host, $user, $pass, $db);
    if (!$conn) {
        die("Koneksi gagal: " . mysqli_connect_error());
    }
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT id, password FROM users WHERE email='$email'");
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="login-section">
            <h2 class="login-title">Login User Kursus</h2>
            <?php if ($error): ?>
                <div style="color:red;"><?= $error ?></div>
            <?php endif; ?>
            <form class="login-form" method="post" action="#">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" class="btn btn-cta">Login</button>
            </form>
            <p class="login-info">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
        </section>
    </main>

  <footer>
    <div class="footer-content">
        &copy; <?php echo date('Y'); ?> Pejuang Code Camp. All rights reserved.
    </div>
</footer>
</body>
</html>