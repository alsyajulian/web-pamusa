<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM akun WHERE username = '$username' AND password = '$password'");
    $data  = mysqli_fetch_array($query);

    if ($data) {
        if ($data['status'] == 'Nonaktif') {
            header("Location: login.php?pesan=gagal");
            exit();
        }

        $_SESSION['id_akun']  = $data['id_akun'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level'];

        // <<< PASTIKAN INI BERALIH KE admin.php >>>
        header("Location: admin.php");
        exit();
    } else {
        header("Location: login.php?pesan=gagal");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>