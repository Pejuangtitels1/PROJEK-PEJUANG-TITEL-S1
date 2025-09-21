# Pejuang Code Camp - Education Website

## Deskripsi
Pejuang Code Camp adalah website edukasi berbasis PHP yang menyediakan fitur registrasi, login, katalog materi belajar, dan informasi seputar dunia pemrograman. Website ini menggunakan arsitektur Model-View-Controller (MVC) agar mudah dikembangkan dan dipelihara.

## Struktur Proyek
```
education-website/
├── src/
│   ├── config/
│   │   └── database.php         # Konfigurasi koneksi database
│   ├── controllers/
│   │   └── UserController.php   # Logika dan aksi user
│   ├── models/
│   │   └── User.php             # Model data user
│   └── views/
│       ├── about.php            # Halaman tentang
│       ├── detail.php           # Halaman detail materi
│       ├── footer.php           # Footer website
│       ├── header.php           # Header dan navigasi
│       ├── index.php            # Beranda utama
│       ├── kontak.php           # Halaman kontak
│       ├── login.php            # Form login
│       ├── logout.php           # Proses logout
│       ├── materi.php           # Katalog materi belajar
│       └── register.php         # Form registrasi user
├── public/
│   ├── css/
│   │   └── styles.css           # Style utama website
│   ├── js/
│   │   ├── script.js            # JS animasi & navigasi
│   │   └── main.js              # JS validasi form (opsional)
│   ├── assets/
│   │   └── Logo-kursus.jpg      # Logo website
│   │   └── Dashboard 1.jpg      # Gambar dashboard
│   │   └── ...                  # Gambar lainnya
├── database/
│   └── schema.sql               # Struktur dan data awal database
└── README.md                    # Dokumentasi proyek
```

## Cara Instalasi & Setup
1. **Clone repository** ke komputer Anda.
2. **Import database**:
   - Buka phpMyAdmin/MySQL dan import file `database/schema.sql`.
   - Pastikan database bernama `education-website` sudah dibuat.
3. **Konfigurasi koneksi database**:
   - Edit file `src/config/database.php` sesuai host, username, password, dan nama database Anda.
4. **Jalankan aplikasi**:
   - Gunakan XAMPP/Laragon/WAMP dan akses `http://localhost/education-website/src/views/index.php` di browser.

## Fitur Utama
- Registrasi dan login user
- Katalog materi belajar (Frontend, Backend, Mobile, Data Science)
- Halaman tentang, kontak, dan testimoni
- Responsive design & navigasi mobile
- Animasi gambar dan hamburger menu

## Penggunaan
- User dapat mendaftar dan login untuk mengakses materi belajar.
- Materi dapat diakses melalui menu "Materi".
- Informasi tentang website dan kontak tersedia di menu terkait.

## Kontribusi
Kontribusi sangat terbuka! Silakan buat pull request atau issue untuk saran dan perbaikan.

## Lisensi
Proyek ini menggunakan lisensi MIT.

---

**Tim Pejuang Code Camp**  
Belajar. Berjuang. Sukses Bersama!
