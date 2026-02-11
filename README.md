# Aplikasi Pengaduan Sarana Prasarana Sekolah

Aplikasi berbasis web yang dirancang untuk memfasilitasi siswa dalam melaporkan kerusakan atau masalah terkait sarana dan prasarana di lingkungan sekolah. Laporan ini kemudian dapat dikelola, ditindaklanjuti, dan diberikan umpan balik (feedback) oleh administrator sekolah.

## 📋 Fitur Utama

### 1. Halaman Login (Multi-Level)
<img width="1365" height="688" alt="image" src="https://github.com/user-attachments/assets/2edd09ed-2056-4655-808f-903d7f7bc9b5" />

- Autentikasi untuk dua level pengguna: **Admin** dan **Siswa**.
- Desain antarmuka modern dengan gaya _Glassmorphism_.

### 2. Panel Siswa (Pelapor)
<img width="1365" height="686" alt="image" src="https://github.com/user-attachments/assets/0e5f67ca-665d-4b96-a674-cb5da3d9c68d" />

- **Buat Pengaduan:** Form untuk mengirim aspirasi dengan detail kategori (Fasilitas, Kebersihan, Keamanan, Lainnya), lokasi, dan keterangan masalah.
- **Riwayat Laporan:** Melihat daftar laporan yang telah dikirim beserta status pengerjaan dan feedback dari admin.
- **Status Real-time:** Mengetahui apakah laporan sedang "Menunggu", "Sedang Diproses", atau "Selesai".

### 3. Panel Admin (Pengelola)
<img width="1365" height="685" alt="image" src="https://github.com/user-attachments/assets/7a832583-60a1-4899-a170-0b0277715f81" />
<br>
<img width="1365" height="685" alt="image" src="https://github.com/user-attachments/assets/dff55847-39be-4679-8e25-2e04a189c0bc" />

- **Dashboard Laporan:** Melihat seluruh laporan yang masuk dari siswa.
- **Manajemen Status:** Mengubah status laporan (Sedang Diproses / Selesai).
- **Feedback:** Memberikan tanggapan atau balasan atas laporan siswa.
- **Hapus Data:** Menghapus laporan yang tidak valid atau sudah selesai.

---

## 🛠️ Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP (Native)
- **Database:** MySQL
- **Frontend Framework:** Bootstrap 5.3
- **Styling:** CSS3 (Custom Glassmorphism UI)
- **Icons:** Bootstrap Icons
- **Server:** Apache (via XAMPP)

---

## ⚙️ Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal (Localhost):

### 1. Persiapan Lingkungan

Pastikan Anda telah menginstal **XAMPP** atau aplikasi server lokal sejenis yang mendukung PHP dan MySQL.

### 2. Penempatan File

1.  Buka folder instalasi XAMPP (biasanya di `C:\xampp`).
2.  Masuk ke folder `htdocs`.
3.  Buat folder baru, misalnya `pengaduan_sekolah`.
4.  Salin semua file source code aplikasi ini ke dalam folder tersebut.

### 3. Konfigurasi Database

1.  Buka browser dan akses `http://localhost/phpmyadmin`.
2.  Buat database baru dengan nama: **`pengaduan`**.
3.  Klik tab **SQL** pada database tersebut, lalu salin dan jalankan perintah SQL berikut untuk membuat tabel dan data awal:

```sql
-- Tabel Siswa
CREATE TABLE siswa (
    nis VARCHAR(20) PRIMARY KEY,
    nama_siswa VARCHAR(100),
    kelas VARCHAR(20),
    password VARCHAR(255)
);

-- Tabel Admin
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    nama_admin VARCHAR(100)
);

-- Tabel Kategori
CREATE TABLE kategori (
    id_kategori INT PRIMARY KEY,
    ket_kategori VARCHAR(50)
);

-- Tabel Input Aspirasi (Laporan Utama)
CREATE TABLE input_aspirasi (
    id_input INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20),
    id_kategori INT,
    lokasi VARCHAR(100),
    ket TEXT,
    tgl_pengaduan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Aspirasi (Status & Feedback)
CREATE TABLE aspirasi (
    id_aspirasi INT AUTO_INCREMENT PRIMARY KEY,
    id_input INT,
    status ENUM('Menunggu', 'Sedang Diproses', 'Selesai') DEFAULT 'Menunggu',
    feedback TEXT
);

-- Insert Data Dummy Kategori (PENTING)
INSERT INTO kategori (id_kategori, ket_kategori) VALUES
(1, 'Fasilitas Sekolah'),
(2, 'Kebersihan'),
(3, 'Keamanan'),
(4, 'Lainnya');

-- Insert Akun Admin (Default)
INSERT INTO admin (username, password, nama_admin) VALUES ('admin', 'admin', 'Administrator');

-- Insert Akun Siswa (Contoh)
INSERT INTO siswa (nis, nama_siswa, kelas, password) VALUES ('12345', 'Budi Santoso', 'XII RPL 1', '12345');
```

### 4. Konfigurasi Koneksi (Opsional)

Jika Anda menggunakan password untuk database MySQL Anda, buka file `koneksi.php` dan sesuaikan baris berikut:

```php
$koneksi = mysqli_connect("127.0.0.1", "root", "PASSWORD_ANDA", "pengaduan");
```

---

## 🚀 Cara Penggunaan

1.  Buka browser dan akses: `http://localhost/pengaduan_sekolah` (sesuaikan dengan nama folder Anda).

### Login Admin

- **Username:** `admin`
- **Password:** `admin`
- **Level:** Pilih "Admin"

### Login Siswa

- **Username (NIS):** `12345`
- **Password:** `12345`
- **Level:** Pilih "Siswa"

---

## 📂 Struktur File

- `index.php` - Halaman Login utama.
- `koneksi.php` - File konfigurasi koneksi database.
- `admin.php` - Dashboard utama untuk Admin.
- `siswa.php` - Dashboard utama untuk Siswa (Form & Tabel).
- `proses_login.php` - Logika autentikasi user.
- `Tambah_Aspirasi.php` - Logika penyimpanan laporan siswa.
- `proses_edit.php` - Logika update status/feedback oleh admin.
- `hapus_aspirasi.php` - Logika penghapusan data.
- `logout.php` - Skrip untuk mengakhiri sesi.

---

**© 2026 Aplikasi Pengaduan Sekolah L**
