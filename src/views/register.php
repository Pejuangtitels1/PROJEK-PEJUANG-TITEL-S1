<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "web_pejuang";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$register_error = '';
$register_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $register_error = "Konfirmasi password tidak cocok!";
    } else {
        // Cek email sudah terdaftar
        $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($cek) > 0) {
            $register_error = "Email sudah terdaftar!";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            // Simpan akun baru ke database
            $insert = mysqli_query($conn, "INSERT INTO users (email, password, name) VALUES ('$email', '$hash', '$name')");
            if ($insert) {
                $register_success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
            } else {
                $register_error = "Registrasi gagal. Silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <main>
        <section class="register-section">
            <h2 class="register-title">Registrasi User Kursus</h2>
            <?php if ($register_error): ?>
                <div style="color:red;"><?= $register_error ?></div>
            <?php elseif ($register_success): ?>
                <div style="color:green;"><?= $register_success ?></div>
            <?php endif; ?>
            <form class="register-form" method="post" action="#">
                <label for="name">Nama Lengkap:</label>
                <input type="text" id="name" name="name" required>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <label for="confirm_password">Konfirmasi Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <button type="submit" class="btn btn-cta">Daftar</button>
            </form>
            <p class="register-info">Sudah punya akun? <a href="login.php">Login di sini</a></p>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>