<?php
include __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'];

// Ambil data buku terlebih dahulu
$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = $id")
);

// Hapus file cover jika ada
if (!empty($data['cover']) && file_exists(__DIR__ . '/../uploads/' . $data['cover'])) {
    unlink(__DIR__ . '/../uploads/' . $data['cover']);
}

// Hapus data dari database
mysqli_query($conn, "DELETE FROM buku WHERE id_buku = $id");

// Redirect dengan popup sukses
header("Location: index.php?pesan=hapus");
exit;
?>