<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentFile = basename($_SERVER['PHP_SELF']);
if (
    empty($_SESSION['user_id']) &&
    $currentFile !== 'index.php' &&
    $currentFile !== 'login.php' &&
    $currentFile !== 'register.php'
) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../public/css/styles.css">
    <title>Pejuang Code Camp</title>
</head>
<body>
    <div class="main-wrapper">
        <header class="creative-header">
            <div class="header-content">
                <div class="logo-area">
                    <div class="logo-wrapper">
                        <img src="../../public/assets/Logo-kursus.jpg" alt="Logo Kursus" class="logo">
                    </div>
                    <div class="header-title-area">
                        <h1>Pejuang Code Camp</h1>
                        <span class="header-tagline">Belajar. Berjuang. Sukses Bersama!</span>
                    </div>
                </div>
                <div style="margin-left:auto; display:flex; align-items:center;">
                    <button id="hamburger-btn" class="hamburger-btn" aria-label="Buka Menu">☰</button>
                </div>
                <nav class="main-nav" id="main-nav">
                    <?php if (empty($_SESSION['user_id'])): ?>
                        <a href="index.php">Beranda</a>
                        <a href="about.php">Tentang</a>
                        <a href="kontak.php">Kontak</a>
                        <a href="login.php" class="btn-login">Login</a>
                    <?php else: ?>
                        <a href="index.php">Beranda</a>
                        <a href="materi.php">Materi</a>
                        <a href="about.php">Tentang</a>
                        <a href="kontak.php">Kontak</a>
                        <a href="logout.php" class="btn-login">Logout</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>
    </div>
    <script src="../../public/js/script.js"></script>
</body>
</html>