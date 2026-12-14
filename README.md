# Tugas Praktikum Pemrograman Web – Pertemuan 10
## Login and Session

Project sederhana menggunakan PHP Native dan MySQL.

### Fitur
- Register akun baru
- Login menggunakan email dan password
- Password hashing dengan `password_hash()`
- Verifikasi password dengan `password_verify()`
- Session untuk menyimpan status login
- Proteksi halaman dashboard
- Logout untuk mengakhiri session

### Teknologi
PHP Native, MySQL, HTML, dan CSS.

### Struktur Folder
```text
login-session/
├── config/database.php
├── assets/style.css
├── register.php
├── login.php
├── dashboard.php
├── logout.php
├── index.php
├── database.sql
├── README.md
└── .gitignore
```

### Cara Menjalankan
1. Install dan jalankan XAMPP.
2. Salin folder `login-session` ke dalam `htdocs`.
3. Jalankan Apache dan MySQL.
4. Buka `http://localhost/phpmyadmin`.
5. Import file `database.sql`.
6. Periksa konfigurasi database di `config/database.php`.
7. Buka `http://localhost/login-session/`.

### Cara Menguji
1. Buat akun melalui halaman Register.
2. Login dengan email dan password yang didaftarkan.
3. Pastikan Dashboard tampil setelah login berhasil.
4. Logout, lalu coba buka `dashboard.php`. Sistem akan mengarahkan pengguna ke halaman Login.

### Konfigurasi Database Default XAMPP
- Host: `localhost`
- Database: `login_session`
- Username: `root`
- Password: kosong

Sesuaikan konfigurasi jika pengaturan MySQL di komputer berbeda.
