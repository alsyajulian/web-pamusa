<?php
include 'koneksi.php';

// ==================== SIMPAN / UPDATE ====================
if (isset($_POST['simpan_akun'])) {
    $id       = $_POST['id_akun'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level    = $_POST['level'];
    $status   = $_POST['status'];

    if ($id == "") {
        // TAMBAH DATA BARU
        mysqli_query($koneksi, "INSERT INTO akun (username, password, level, status) 
                                VALUES ('$username', '$password', '$level', '$status')");
        $pesan = "Data akun berhasil ditambahkan!";
    } else {
        // UPDATE DATA
        mysqli_query($koneksi, "UPDATE akun SET 
                                username = '$username',
                                password = '$password',
                                level = '$level',
                                status = '$status' 
                                WHERE id_akun = $id");
        $pesan = "Data akun berhasil diupdate!";
    }
    
    header("Location: admin.php?pesan=" . urlencode($pesan));
    exit();
}

// ==================== HAPUS ====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM akun WHERE id_akun = $id");
    header("Location: admin.php?pesan=Data akun berhasil dihapus!");
    exit();
}
?>