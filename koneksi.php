<?php
// Koneksi ke database
 $host = "localhost";
 $user = "root";        // default XAMPP
 $pass = "";            // default XAMPP kosong
 $db   = "db_smkn4";

 $koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>