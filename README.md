## ResepKu - Resep Andalan Keluarga

**ResepKu** adalah aplikasi web sederhana berbasis komunitas yang memungkinkan pengguna untuk berbagi, mencari, dan mengelola resep masakan favorit mereka. Proyek ini dibuat untuk mendemonstrasikan kemampuan dasar pengembangan web Full Stack menggunakan PHP Native.

## Fitur Utama

* **Autentikasi User:** Sistem Login dan Register (Pendaftaran Akun) dengan enkripsi password (MD5).
* **CRUD Resep:** Pengguna dapat Menulis, Membaca, Mengedit, dan Menghapus resep.
* **Upload Gambar:** Mendukung unggah foto masakan saat membuat resep.
* **Pencarian (Search):** Fitur pencarian resep berdasarkan judul masakan.
* **Hak Akses (Authorization):** Keamanan tingkat lanjut di mana pengguna **hanya dapat mengedit atau menghapus resep miliknya sendiri**.
* **Desain Responsif:** Tampilan modern dan rapi menggunakan **Bootstrap 5**, nyaman dibuka di HP maupun Laptop.

## Teknologi yang Digunakan

* **Bahasa Pemrograman:** PHP (Native)
* **Database:** MySQL / MariaDB
* **Frontend:** HTML5, Bootstrap 5 (CDN)
* **Server Environment:** XAMPP (Apache)

## Struktur Database

Aplikasi ini menggunakan database bernama `db_resep` dengan dua tabel utama:
1.  **user:** Menyimpan data pengguna (id, nama_lengkap, username, password).
2.  **resep:** Menyimpan data masakan (id, judul, bahan, langkah, gambar, tanggal, user_id).

## Cara Instalasi (How to Run)

Jika Anda ingin mencoba menjalankan proyek ini di komputer lokal Anda, ikuti langkah berikut:

1.  **Clone atau Download** repository ini.
2.  Pindahkan folder proyek ke dalam direktori server lokal Anda (misal: `C:\xampp\htdocs\apk_resep`).
3.  Buka **phpMyAdmin** dan buat database baru dengan nama `db_resep`.
4.  **Import** file `db_resep.sql` yang ada di dalam folder proyek ke database yang baru dibuat.
5.  Sesuaikan konfigurasi database di file `koneksi.php` jika diperlukan (default: user `root`, password kosong).
6.  Buka browser dan akses `http://localhost/apk_resep`.