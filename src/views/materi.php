<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
include 'header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Jalur Belajar</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <main>
        <section class="materi-section">
            <h2 class="materi-title">Katalog Jalur Belajar</h2>
            <div class="jalur-list">
                <div class="jalur-item creative-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/2721/2721297.png" alt="Frontend" class="jalur-icon">
                    <h3>Frontend Developer</h3>
                    <h4 class="materi-subtitle">Materi Frontend</h4>
                    <ul class="materi-list">
                        <li>
                            <span class="materi-title">HTML Dasar & Struktur</span>
                            <span class="materi-desc">Pelajari tag-tag dasar HTML, struktur dokumen, dan cara membangun halaman web yang rapi dan semantik.</span>
                            <a href="https://www.w3schools.com/html/" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/qz0aGYrrlhU?rel=0" title="HTML Dasar & Struktur" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">CSS & Responsive Design</span>
                            <span class="materi-desc">Pahami cara mengatur tampilan web dengan CSS, membuat layout responsif, dan mempercantik desain website.</span>
                            <a href="https://www.freecodecamp.org/news/css-beginners-handbook/" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/OEV8gMkCHXQ?rel=0" title="CSS & Responsive Design" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">JavaScript Interaktif</span>
                            <span class="materi-desc">Belajar dasar JavaScript untuk membuat halaman web interaktif, manipulasi DOM, dan event handling.</span>
                            <a href="https://javascript.info/" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/PkZNo7MFNFg?rel=0" title="JavaScript Interaktif" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                    </ul>
                </div>
                <div class="jalur-item creative-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/5969/5969059.png" alt="Backend" class="jalur-icon">
                    <h3>Backend Developer</h3>
                    <h4 class="materi-subtitle">Materi Backend</h4>
                    <ul class="materi-list">
                        <li>
                            <span class="materi-title">Dasar PHP & Database</span>
                            <span class="materi-desc">Kenali sintaks dasar PHP, koneksi ke database MySQL, dan pembuatan aplikasi backend sederhana.</span>
                            <a href="https://www.php.net/manual/en/tutorial.php" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/HrG7bdy8V6I?rel=0" title="Dasar PHP & Database" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">API & Otentikasi</span>
                            <span class="materi-desc">Pelajari konsep API, cara membuat dan mengonsumsi API, serta sistem otentikasi pengguna.</span>
                            <a href="https://www.postman.com/api-platform/" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/lsMQRaeKNDk?rel=0" title="API & Otentikasi" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">Framework Backend</span>
                            <span class="materi-desc">Mengenal framework populer seperti Laravel, dan membangun aplikasi backend yang scalable.</span>
                            <a href="https://laravel.com/docs" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/ImtZ5yENzgE?rel=0" title="Framework Backend" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                    </ul>
                </div>
                <div class="jalur-item creative-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/1055/1055687.png" alt="Mobile" class="jalur-icon">
                    <h3>Mobile Developer</h3>
                    <h4 class="materi-subtitle">Materi Mobile</h4>
                    <ul class="materi-list">
                        <li>
                            <span class="materi-title">Pengenalan Android</span>
                            <span class="materi-desc">Dasar-dasar pengembangan aplikasi Android, struktur project, dan pembuatan UI sederhana.</span>
                            <a href="https://developer.android.com/guide" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/fis26HvvDII?rel=0" title="Pengenalan Android" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">Dasar Flutter</span>
                            <span class="materi-desc">Belajar membuat aplikasi mobile multiplatform dengan Flutter, widget, dan layout dasar.</span>
                            <a href="https://docs.flutter.dev/get-started/install" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/x0uinJvhNxI?rel=0" title="Dasar Flutter" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">Integrasi API Mobile</span>
                            <span class="materi-desc">Cara menghubungkan aplikasi mobile dengan API, parsing data, dan menampilkan hasil di aplikasi.</span>
                            <a href="https://developer.android.com/training/volley/simple" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/5b6k5Fb7w1o?rel=0" title="Integrasi API Mobile" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                    </ul>
                </div>
                <div class="jalur-item creative-card">
                    <img src="https://cdn-icons-png.flaticon.com/512/2721/2721304.png" alt="Data Science" class="jalur-icon">
                    <h3>Data Science</h3>
                    <h4 class="materi-subtitle">Materi Data Science</h4>
                    <ul class="materi-list">
                        <li>
                            <span class="materi-title">Dasar Python & Data</span>
                            <span class="materi-desc">Pengenalan Python untuk data science, manipulasi data dengan Pandas, dan analisis sederhana.</span>
                            <a href="https://www.learnpython.org/" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/rfscVS0vtbw?rel=0" title="Dasar Python & Data" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">Visualisasi Data</span>
                            <span class="materi-desc">Membuat grafik dan visualisasi data dengan Matplotlib/Seaborn untuk insight yang lebih baik.</span>
                            <a href="https://seaborn.pydata.org/tutorial.html" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/0D9kT0KihmY?rel=0" title="Visualisasi Data" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                        <li>
                            <span class="materi-title">Machine Learning Pemula</span>
                            <span class="materi-desc">Konsep dasar machine learning, algoritma sederhana, dan implementasi dengan Scikit-learn.</span>
                            <a href="https://scikit-learn.org/stable/tutorial/basic/tutorial.html" target="_blank" rel="noopener noreferrer" class="materi-link">[Materi Google]</a>
                            <iframe width="100%" height="180" src="https://www.youtube.com/embed/GwIo3gDZCVQ?rel=0" title="Machine Learning Pemula" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>
    <footer>
        <div class="footer-content">
            &copy; <?php echo date('Y'); ?> Pejuang Code Camp. All rights reserved.
        </div>
    </footer>
</body>
</html>