<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php?pesan=akses_ditolak");
    exit;
}

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke halaman login dengan popup "Logout berhasil"
header("Location: login.php?pesan=logout");
exit;
?>