<?php
include 'koneksi.php';

if (!isset($_POST['simpan'])) {
    header("Location: index.php");
    exit();
}

// 2. Cek apakah tombol simpan sudah diklik
if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $kategori = (int)$_POST['kategori'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];

    // 3. Query Insert
    $query = "INSERT INTO input_aspirasi (nis,id_kategori, lokasi, ket) VALUES ('$nis','$kategori', '$lokasi', '$keterangan')";
    $simpan = mysqli_query($koneksi, $query);
    if ($simpan) {
        // Ambil ID dari input_aspirasi yang baru saja dibuat
        $id_input = mysqli_insert_id($koneksi);
        // Insert ke tabel aspirasi hanya dengan id_input, kolom lain dibiarkan default/kosong
        mysqli_query($koneksi, "INSERT INTO aspirasi (id_input) VALUES ('$id_input')");

        echo "<script>alert('Data Berhasil Disimpan!'); window.location='siswa.php';</script>";
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($koneksi);
    }
}
