<?php
include 'koneksi.php';

if (isset($_GET['id_input'])) {
    $id_input = $_GET['id_input'];

    // 1. Hapus data tanggapan/status di tabel aspirasi terlebih dahulu (jika ada)
    $query_aspirasi = "DELETE FROM aspirasi WHERE id_input='$id_input'";
    mysqli_query($koneksi, $query_aspirasi);

    // 2. Hapus data laporan utama di tabel input_aspirasi
    $query_input = "DELETE FROM input_aspirasi WHERE id_input='$id_input'";
    $result = mysqli_query($koneksi, $query_input);

    if ($result) {
        echo "<script>window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal Menghapus Data!'); window.location='admin.php';</script>";
    }
} else {
    header("location: index.php");
}
