<?php
include 'koneksi.php';

if (!isset($_POST['simpan'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $id_input = $_POST['id_input'];
    $feedback = $_POST['feedback'];
    $status = $_POST['status'];

    $query = "UPDATE aspirasi SET status='$status', feedback='$feedback' WHERE id_input='$id_input'";

    $result = mysqli_query($koneksi, $query);
    if ($result) {
        echo "<script>alert('Data Berhasil Disimpan!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal Menyimpan Data!'); window.location='admin.php';</script>";
    }
}
