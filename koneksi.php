<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika file ini diakses secara langsung di browser, arahkan ke index.php
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    header("Location: index.php");
    exit();
}

$koneksi = mysqli_connect("127.0.0.1", "root", "", "pengaduan");
$query = mysqli_query($koneksi, "
    SELECT 
        siswa.nis, 
        siswa.nama_siswa, 
        siswa.kelas, 
        kategori.ket_kategori, 
        input_aspirasi.id_input, 
        input_aspirasi.lokasi, 
        input_aspirasi.ket, 
        aspirasi.id_aspirasi, 
        aspirasi.status, 
        aspirasi.feedback 
    FROM siswa 
    INNER JOIN input_aspirasi ON siswa.nis = input_aspirasi.nis 
    left JOIN aspirasi ON input_aspirasi.id_input = aspirasi.id_input 
    LEFT JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori 
    ORDER BY input_aspirasi.id_input DESC
");
