<?php
include 'koneksi.php';

// ==================== SIMPAN / UPDATE ====================
if (isset($_POST['simpan_siswa'])) {
    $id             = $_POST['id_siswa'];
    $nis            = $_POST['nis'];
    $nama_siswa     = $_POST['nama_siswa'];
    $id_kelas       = $_POST['id_kelas'];
    $jenis_kelamin  = $_POST['jenis_kelamin'];
    $tempat_lahir   = $_POST['tempat_lahir'];
    $tgl_lahir      = $_POST['tgl_lahir'];

    if ($id == "") {
        // TAMBAH DATA BARU
        mysqli_query($koneksi, "INSERT INTO siswa (nis, nama_siswa, id_kelas, jenis_kelamin, tempat_lahir, tgl_lahir) 
                                VALUES ('$nis', '$nama_siswa', $id_kelas, '$jenis_kelamin', '$tempat_lahir', '$tgl_lahir')");
        $pesan = "Data siswa berhasil ditambahkan!";
    } else {
        // UPDATE DATA
        mysqli_query($koneksi, "UPDATE siswa SET 
                                nis = '$nis',
                                nama_siswa = '$nama_siswa',
                                id_kelas = $id_kelas,
                                jenis_kelamin = '$jenis_kelamin',
                                tempat_lahir = '$tempat_lahir',
                                tgl_lahir = '$tgl_lahir' 
                                WHERE id_siswa = $id");
        $pesan = "Data siswa berhasil diupdate!";
    }
    
    header("Location: admin.php?pesan=" . urlencode($pesan));
    exit();
}

// ==================== HAPUS ====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM siswa WHERE id_siswa = $id");
    header("Location: admin.php?pesan=Data siswa berhasil dihapus!");
    exit();
}
?>