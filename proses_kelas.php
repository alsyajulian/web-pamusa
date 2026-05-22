<?php
include 'koneksi.php';

// ==================== SIMPAN / UPDATE ====================
if (isset($_POST['simpan_kelas'])) {
    $id         = $_POST['id_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $jurusan    = $_POST['jurusan'];
    $wali_kelas = $_POST['wali_kelas'];

    if ($id == "") {
        // TAMBAH DATA BARU
        mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, jurusan, wali_kelas) 
                                VALUES ('$nama_kelas', '$jurusan', '$wali_kelas')");
        $pesan = "Data kelas berhasil ditambahkan!";
    } else {
        // UPDATE DATA
        mysqli_query($koneksi, "UPDATE kelas SET 
                                nama_kelas = '$nama_kelas',
                                jurusan = '$jurusan',
                                wali_kelas = '$wali_kelas' 
                                WHERE id_kelas = $id");
        $pesan = "Data kelas berhasil diupdate!";
    }
    
    header("Location: admin.php?pesan=" . urlencode($pesan));
    exit();
}

// ==================== HAPUS ====================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas = $id");
    header("Location: admin.php?pesan=Data kelas berhasil dihapus!");
    exit();
}
?>