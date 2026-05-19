<?php
include __DIR__ . '/../config/koneksi.php';

$id = $_GET['id'];

// Ambil data peminjaman
$data = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM peminjaman
    WHERE id_pinjam = '$id'
"));

// Hitung keterlambatan
$today = date('Y-m-d');
$tgl_kembali = $data['tanggal_kembali'];

$selisih = (strtotime($today) - strtotime($tgl_kembali)) / (60 * 60 * 24);

// Tarif denda per hari
$tarif_denda = 1000;

// Jika telat
if ($selisih > 0) {
    $denda = $selisih * $tarif_denda;
} else {
    $denda = 0;
}

// Update status dan denda
mysqli_query($conn, "
    UPDATE peminjaman
    SET status = 'kembali',
        denda = '$denda'
    WHERE id_pinjam = '$id'
");

// Kembalikan stok buku
mysqli_query($conn, "
    UPDATE buku b
    JOIN detail_pinjaman d ON b.id_buku = d.id_buku
    SET b.stok = b.stok + d.jumlah
    WHERE d.id_pinjam = '$id'
");

header("Location: index.php?success=kembali");
exit;
?>