<?php
session_start();

// Hancurkan semua session
session_destroy();

// Redirect ke login dengan pesan
header("Location: login.php?pesan=logout");
exit();
?>