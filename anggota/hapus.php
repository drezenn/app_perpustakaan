<?php
include __DIR__ . '/../config/koneksi.php';

// Cek login dan hanya admin yang boleh menghapus
session_start();

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID anggota
$id = $_GET['id'] ?? 0;

// Validasi ID
if ($id == 0) {
    header("Location: index.php?error=id");
    exit;
}

// Cegah admin menghapus dirinya sendiri (opsional)
if ($id == $_SESSION['id_user']) {
    header("Location: index.php?error=self_delete");
    exit;
}

// Hapus data anggota
mysqli_query($conn, "DELETE FROM user WHERE id_user = '$id' AND role = 'anggota'");

// Redirect kembali ke halaman anggota dengan popup sukses
header("Location: index.php?success=hapus");
exit;
?>