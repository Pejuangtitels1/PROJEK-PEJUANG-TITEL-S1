<?php
session_start();
$isPublic = isset($_GET['public']) && $_GET['public'] == '1';
if (!isset($_SESSION['user_id']) && !$isPublic) {
    header("Location: login.php");
    exit();
}
include 'header.php';
?>
<link rel="stylesheet" href="../../public/css/styles.css">

<main>
    <section class="hero">
        <div class="hero-img-box img1">
            <img src="../../public/assets/Dashboard 1.jpg" alt="Pejuang Code Camp">
        </div>
        <div class="hero-text-box1">
            <h2>DARI KAMI PARA PEJUANG</h2>
        </div>
        <div class="hero-img-box img2">
            <img src="../../public/assets/Dashboard 2.jpg" alt="Pejuang Code Camp" class="fade-in-img">
            <div class="ceo-message">
                <h2>Halo Pejuang Code!</h2>
                <p>
                    Di setiap baris kode ada peluang, dan di setiap perjuangan ada masa depan.<br>
                    Jangan takut gagal, karena kegigihan adalah kunci menuju keberhasilan.<br>
                    Bersama Pejuang Code Camp, mari kita taklukkan tantangan dan ciptakan karya yang menginspirasi dunia.
                </p>
                <div class="ceo-sign">Salam Juang,<br>CEO Pejuang Code Camp</div>
            </div>
        </div>
        <div class="hero-img-box img3">
            <img src="../../public/assets/Dashboard 3.jpg" alt="Pejuang Code Camp" class="fade-in-img">
            <div class="ceo-message">
                <h2>Halo Pejuang Code!</h2>
                <p>
                    Saya percaya, setiap orang bisa belajar coding asal mau berjuang dan konsisten.
                    Jangan takut dengan error, karena justru dari situlah skill kita terasah. Di Pejuang Code Camp,
                    saya akan mendampingi langkah demi langkah agar Anda tidak hanya bisa menulis kode,
                    tapi juga membangun solusi nyata yang bermanfaat.
                </p>
                <div class="ceo-sign">Salam Hangat,<br>Mentor Pejuang Code Camp</div>
            </div>
        </div>
        <div class="hero-img-box img4">
            <img src="../../public/assets/Dashboard 5.jpg" alt="Pejuang Code Camp" class="fade-in-img">
            <div class="ceo-message">
                <h2>Halo Pejuang Code!</h2>
                <p>
                    Selamat datang di website resmi Pejuang Code Camp.
                    Saya sebagai admin akan memastikan Anda mendapatkan informasi terbaru seputar kelas, jadwal, hingga update materi.
                    Jangan ragu untuk menjelajah setiap halaman, membaca artikel, dan mengikuti semua pembelajaran yang tersedia.
                    Jika ada kendala, saran, atau pertanyaan, admin selalu siap membantu.
                </p>
                <div class="ceo-sign">Salam Hangat,<br>Admin Pejuang Code Camp</div>
            </div>
        </div>
        <div class="hero-text-box2">
            <h2>Jadilah Pejuang Koding!</h2>
            <p class="tagline">Belajar, Naik Level, dan Bangun Proyek Impianmu bersama E-Learning Simpel.</p>
            <a href="materi.php" class="btn btn-cta">Mulai Petualangan Kodingmu!</a>
        </div>
    </section>

    <section class="jalur-belajar">
        <h3>Pilih Jalur Pejuangmu</h3>
        <div class="jalur-list">
            <div class="jalur-item">
                <h4>Frontend Developer</h4>
                <p>Bangun tampilan web interaktif dan responsif.</p>
            </div>
            <div class="jalur-item">
                <h4>Backend Developer</h4>
                <p>Kelola data dan logika aplikasi di balik layar.</p>
            </div>
            <div class="jalur-item">
                <h4>Mobile Developer</h4>
                <p>Ciptakan aplikasi mobile Android & iOS.</p>
            </div>
            <div class="jalur-item">
                <h4>Data Science</h4>
                <p>Analisis data dan temukan insight berharga.</p>
            </div>
        </div>
    </section>

    <section class="testimoni">
        <h3>Testimoni Pejuang Sukses</h3>
        <div class="testimoni-list">
            <blockquote>
                "Berkat E-Learning Simpel, saya berhasil menjadi Frontend Developer di startup impian!"
                <span>- Rina, Pejuang Frontend</span>
            </blockquote>
            <blockquote>
                "Sistem level dan lencana bikin belajar makin seru dan termotivasi!"
                <span>- Budi, Pejuang Backend</span>
            </blockquote>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var fadeImgs = document.querySelectorAll('.fade-in-img');
        fadeImgs.forEach(function(img, idx) {
            img.style.transitionDelay = (idx * 0.18) + 's';
            img.classList.remove('visible');
        });
        var observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.18 });
        fadeImgs.forEach(function(img) {
            observer.observe(img);
        });
    });
</script>
<footer>
    <div class="footer-content">
        &copy; <?php echo date('Y'); ?> Pejuang Code Camp. All rights reserved.
    </div>
</footer>