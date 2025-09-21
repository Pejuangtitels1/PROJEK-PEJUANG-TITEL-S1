<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Page</title>
    <link rel="stylesheet" href="../../public/css/styles.css">
</head>
<body>
    <?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
    include 'header.php';
    ?>
    <main>
        <section id="materi-detail">
            <?php
            $materiIcons = [
                1 => '<svg viewBox="0 0 24 24"><path d="M4 4h16v2H4zm0 4h16v2H4zm0 4h10v2H4zm0 4h10v2H4z"/></svg>',
                2 => '<svg viewBox="0 0 24 24"><path d="M3 17.25V21h3.75l11.06-11.06-3.75-3.75L3 17.25zm2.92.92l8.06-8.06 1.84 1.84-8.06 8.06H5.92v-1.84zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83 3.75 3.75 1.84-1.82z"/></svg>',
                3 => '<svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm1 17.93V20a1 1 0 0 1-2 0v-.07A8.014 8.014 0 0 1 4.07 13H4a1 1 0 0 1 0-2h.07A8.014 8.014 0 0 1 11 4.07V4a1 1 0 0 1 2 0v.07A8.014 8.014 0 0 1 19.93 11H20a1 1 0 0 1 0 2h-.07A8.014 8.014 0 0 1 13 19.93z"/></svg>',
                4 => '<svg viewBox="0 0 24 24"><path d="M20 6H4V4h16zm0 2v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V8zm-2 0H6v12h12z"/></svg>',
                5 => '<svg viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>',
                6 => '<svg viewBox="0 0 24 24"><path d="M3 13h2v-2H3zm2 8h2v-2H5zm0-16h2V3H5zm14 16h2v-2h-2zm0-16h2V3h-2zm-7 18h2v-2h-2zm0-18h2V3h-2zm-7 7h2v-2H5zm14 0h2v-2h-2zm-7 7h2v-2h-2zm0-7h2v-2h-2z"/></svg>',
                7 => '<svg viewBox="0 0 24 24"><path d="M17 1H7a2 2 0 0 0-2 2v18a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2zm0 18H7V5h10z"/></svg>',
                8 => '<svg viewBox="0 0 24 24"><path d="M12 2.5A9.5 9.5 0 1 0 21.5 12 9.51 9.51 0 0 0 12 2.5zm0 17A7.5 7.5 0 1 1 19.5 12 7.51 7.51 0 0 1 12 19.5z"/></svg>',
                9 => '<svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 16H5V5h14z"/></svg>',
                10 => '<svg viewBox="0 0 24 24"><path d="M12 4a8 8 0 1 0 8 8 8.009 8.009 0 0 0-8-8zm0 14a6 6 0 1 1 6-6 6.006 6.006 0 0 1-6 6z"/></svg>',
                11 => '<svg viewBox="0 0 24 24"><path d="M3 17h18v2H3zm0-5h18v2H3zm0-5h18v2H3z"/></svg>',
                12 => '<svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm1 17.93V20a1 1 0 0 1-2 0v-.07A8.014 8.014 0 0 1 4.07 13H4a1 1 0 0 1 0-2h.07A8.014 8.014 0 0 1 11 4.07V4a1 1 0 0 1 2 0v.07A8.014 8.014 0 0 1 19.93 11H20a1 1 0 0 1 0 2h-.07A8.014 8.014 0 0 1 13 19.93z"/></svg>',
            ];
            $materiData = [
                1 => [
                    'title' => 'HTML Dasar & Struktur',
                    'content' => 'Pelajari tag-tag dasar HTML, struktur dokumen, dan cara membangun halaman web yang rapi dan semantik.'
                ],
                2 => [
                    'title' => 'CSS & Responsive Design',
                    'content' => 'Pahami cara mengatur tampilan web dengan CSS, membuat layout responsif, dan mempercantik desain website.'
                ],
                3 => [
                    'title' => 'JavaScript Interaktif',
                    'content' => 'Belajar dasar JavaScript untuk membuat halaman web interaktif, manipulasi DOM, dan event handling.'
                ],
                4 => [
                    'title' => 'Dasar PHP & Database',
                    'content' => 'Kenali sintaks dasar PHP, koneksi ke database MySQL, dan pembuatan aplikasi backend sederhana.'
                ],
                5 => [
                    'title' => 'API & Otentikasi',
                    'content' => 'Pelajari konsep API, cara membuat dan mengonsumsi API, serta sistem otentikasi pengguna.'
                ],
                6 => [
                    'title' => 'Framework Backend',
                    'content' => 'Mengenal framework populer seperti Laravel, dan membangun aplikasi backend yang scalable.'
                ],
                7 => [
                    'title' => 'Pengenalan Android',
                    'content' => 'Dasar-dasar pengembangan aplikasi Android, struktur project, dan pembuatan UI sederhana.'
                ],
                8 => [
                    'title' => 'Dasar Flutter',
                    'content' => 'Belajar membuat aplikasi mobile multiplatform dengan Flutter, widget, dan layout dasar.'
                ],
                9 => [
                    'title' => 'Integrasi API Mobile',
                    'content' => 'Cara menghubungkan aplikasi mobile dengan API, parsing data, dan menampilkan hasil di aplikasi.'
                ],
                10 => [
                    'title' => 'Dasar Python & Data',
                    'content' => 'Pengenalan Python untuk data science, manipulasi data dengan Pandas, dan analisis sederhana.'
                ],
                11 => [
                    'title' => 'Visualisasi Data',
                    'content' => 'Membuat grafik dan visualisasi data dengan Matplotlib/Seaborn untuk insight yang lebih baik.'
                ],
                12 => [
                    'title' => 'Machine Learning Pemula',
                    'content' => 'Konsep dasar machine learning, algoritma sederhana, dan implementasi dengan Scikit-learn.'
                ],
            ];
            $materiId = isset($_GET['materi']) ? $_GET['materi'] : null;
            if ($materiId && isset($materiData[$materiId])) {
                echo '<div class="materi-icon">' . ($materiIcons[$materiId] ?? $materiIcons[1]) . '</div>';
                echo '<h2>' . $materiData[$materiId]['title'] . '</h2>';
                echo '<p>' . $materiData[$materiId]['content'] . '</p>';
            } else {
                echo '<div class="materi-icon">' . $materiIcons[1] . '</div>';
                echo '<h2>Materi tidak ditemukan</h2>';
                echo '<p>Silakan kembali ke daftar materi dan pilih materi yang tersedia.</p>';
            }
            ?>
            <a href="materi.php" class="back-link">← Kembali ke Daftar Materi</a>
        </section>
    </main>
    <?php include 'footer.php'; ?>
</body>
</html>