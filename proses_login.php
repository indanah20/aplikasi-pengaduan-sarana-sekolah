<?php
session_start();
include 'koneksi.php';

if (!isset($_POST['login'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password =  $_POST['password'];
    $level = $_POST['level'];

    if ($level == "admin") {
        $login = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    } else {
        $login = mysqli_query($koneksi, "SELECT * FROM siswa WHERE nis='$username' AND password='$password'");
    }

    $cek = mysqli_num_rows($login);
    $_SESSION['username'] = $username;
    $_SESSION['level'] = $level;

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($login);
        if ($level == "admin") {
            header("location: admin.php");
        } else {
            header("location: siswa.php");
        }
    } else {
        echo "<script>alert('Username atau Password Anda Salah'); window.location='index.php';</script>";
    }
}
