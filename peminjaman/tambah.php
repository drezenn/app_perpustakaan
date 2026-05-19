<?php
include __DIR__ . '/../config/koneksi.php';

session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

$anggota = mysqli_query($conn, "
    SELECT * FROM user
    WHERE role='anggota'
");

$buku = mysqli_query($conn, "
    SELECT * FROM buku
    WHERE stok > 0
");

if (isset($_POST['submit'])) {

    // Ambil data keranjang
    $id_buku_list = $_POST['id_buku'] ?? [];

    if (count($id_buku_list) == 0) {
        echo "<script>alert('Pilih minimal 1 buku!');</script>";
    } else {

        // Simpan ke tabel peminjaman
mysqli_query($conn, "
    INSERT INTO peminjaman (
        id_pinjam,
        id_anggota,
        tanggal_pinjam,
        tanggal_kembali,
        status
    ) VALUES (
        NULL,
        '{$_POST['id_anggota']}',
        '{$_POST['tanggal_pinjam']}',
        '{$_POST['tanggal_kembali']}',
        'dipinjam'
    )
");

        $id_pinjam = mysqli_insert_id($conn);

        // Simpan semua buku di keranjang
        foreach ($id_buku_list as $id_buku) {

            mysqli_query($conn, "
                INSERT INTO detail_pinjaman (
                    id_detail,
                    id_pinjam,
                    id_buku,
                    jumlah
                ) VALUES (
                    NULL,
                    '$id_pinjam',
                    '$id_buku',
                    1
                )
            ");

            // Kurangi stok
            mysqli_query($conn, "
                UPDATE buku
                SET stok = stok - 1
                WHERE id_buku = '$id_buku'
            ");
        }

        header("Location: index.php?success=tambah");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>

<title>Tambah Peminjaman</title>
</head>

<body class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white min-h-screen">

<div class="max-w-5xl mx-auto py-10 px-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-4xl font-bold">📚 Tambah Peminjaman</h1>
            <p class="text-slate-400 mt-2">
                Pilih beberapa buku dan masukkan ke keranjang.
            </p>
        </div>

        <a href="index.php"
           class="bg-white text-slate-900 px-6 py-3 rounded-xl font-semibold shadow hover:scale-105 transition">
            ← Kembali
        </a>
    </div>

    <form method="POST">

        <!-- DATA PEMINJAMAN -->
        <div class="bg-slate-800 rounded-3xl p-8 shadow-2xl mb-8">
            <h2 class="text-2xl font-bold mb-6">📝 Informasi Peminjaman</h2>

            <div class="grid md:grid-cols-3 gap-6">

                <!-- Anggota -->
                <div>
                    <label class="block mb-2 text-slate-300 font-medium">
                        Pilih Anggota
                    </label>
                    <select name="id_anggota"
                            required
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3">
                        <?php while($a = mysqli_fetch_assoc($anggota)) : ?>
                            <option value="<?= $a['id_user'] ?>">
                                <?= $a['nama'] ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Tanggal Pinjam -->
                <div>
                    <label class="block mb-2 text-slate-300 font-medium">
                        Tanggal Pinjam
                    </label>
                    <input
                        type="date"
                        name="tanggal_pinjam"
                        value="<?= date('Y-m-d') ?>"
                        required
                        onclick="this.showPicker()"
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3"
                    >
                </div>

                <!-- Tanggal Kembali -->
                <div>
                    <label class="block mb-2 text-slate-300 font-medium">
                        Tanggal Kembali
                    </label>
                    <input
                        type="date"
                        name="tanggal_kembali"
                        value="<?= date('Y-m-d', strtotime('+7 days')) ?>"
                        required
                        onclick="this.showPicker()"
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3"
                    >
                </div>

            </div>
        </div>

        <!-- PILIH BUKU -->
        <div class="bg-slate-800 rounded-3xl p-8 shadow-2xl mb-8">
            <h2 class="text-2xl font-bold mb-6">📖 Pilih Buku</h2>

            <div class="grid md:grid-cols-3 gap-4">

                <?php while($b = mysqli_fetch_assoc($buku)) : ?>
                <div class="bg-slate-900 border border-slate-700 rounded-2xl p-5 hover:border-blue-500 transition">

                    <h3 class="font-bold text-lg mb-2">
                        <?= $b['judul'] ?>
                    </h3>

                    <p class="text-slate-400 text-sm mb-1">
                        ✍ <?= $b['penulis'] ?>
                    </p>

                    <p class="text-green-400 font-semibold mb-4">
                        📦 Stok: <?= $b['stok'] ?>
                    </p>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input
                            type="checkbox"
                            name="id_buku[]"
                            value="<?= $b['id_buku'] ?>"
                            class="w-5 h-5 accent-blue-500"
                        >
                        <span class="font-medium">Tambah ke Keranjang</span>
                    </label>

                </div>
                <?php endwhile; ?>

            </div>
        </div>

        <!-- KERANJANG -->
        <div class="bg-slate-800 rounded-3xl p-8 shadow-2xl mb-8">
            <h2 class="text-2xl font-bold mb-4">🛒 Keranjang Peminjaman</h2>

            <p class="text-slate-400 mb-4">
                Centang buku yang ingin dipinjam.
                Anda dapat memilih banyak buku sekaligus.
            </p>

            <div class="bg-slate-900 rounded-xl p-4 text-slate-300">
                📚 Maksimal peminjaman tergantung aturan perpustakaan.
            </div>
        </div>

        <!-- BUTTON -->
        <button
            type="submit"
            name="submit"
            class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 py-4 rounded-2xl font-bold text-lg shadow-xl hover:scale-105 transition"
        >
            💾 Simpan Peminjaman
        </button>

    </form>

</div>

</body>
</html>