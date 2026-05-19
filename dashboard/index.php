<?php
include __DIR__ . '/../config/koneksi.php';

session_start();
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

// HITUNG DATA DARI DATABASE
$total_buku = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM buku")
);

$total_anggota = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM user WHERE role='anggota'")
);

$total_pinjam = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peminjaman")
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Perpustakaan</title>
<script src="https://cdn.tailwindcss.com"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen flex">

<!-- SIDEBAR -->
<div class="w-72 bg-slate-900 text-white shadow-2xl min-h-screen p-6">

    <!-- Logo -->
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold tracking-wide">
            📚 PerpusApp
        </h1>
        <p class="text-slate-400 text-sm mt-2">
            Sistem Informasi Perpustakaan
        </p>
    </div>

    <!-- Menu -->
    <nav class="space-y-3">

        <a href="../dashboard/index.php"
           class="flex items-center gap-3 bg-blue-600 px-4 py-3 rounded-xl font-semibold shadow-lg">
            🏠 Dashboard
        </a>

        <a href="../buku/index.php"
           class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition duration-300">
            📚 Buku
        </a>

        <a href="../anggota/index.php"
           class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition duration-300">
            👥 Anggota
        </a>

        <a href="../peminjaman/index.php"
           class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition duration-300">
            🔄 Peminjaman
        </a>

        <a href="../laporan/index.php"
           class="flex items-center gap-3 text-slate-300 hover:bg-slate-800 px-4 py-3 rounded-xl transition duration-300">
            📊 Laporan
        </a>

    </nav>

</div>

<!-- CONTENT -->
<div class="flex-1 p-8">

    <!-- HEADER -->
    <div class="bg-white rounded-3xl shadow-xl p-6 mb-8 flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Dashboard Admin
            </h1>
            <p class="text-slate-500 mt-2">
                Selamat datang kembali,
                <span class="font-semibold text-blue-600">
                    <?= $_SESSION['nama']; ?>
                </span> 👋
            </p>
        </div>

        <a href="../auth/logout.php"
           class="bg-red-500 text-white px-5 py-3 rounded-xl font-semibold shadow hover:bg-red-600 transition">
            🚪 Logout
        </a>

    </div>

    <!-- STATISTIK -->
    <div class="grid md:grid-cols-3 gap-6">

        <!-- TOTAL BUKU -->
        <div class="bg-white rounded-3xl shadow-xl p-6 border-l-8 border-blue-500 hover:scale-105 transition duration-300">
            <div class="text-5xl mb-4">📚</div>
            <p class="text-slate-500 text-sm uppercase tracking-wide">
                Total Buku
            </p>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">
                <?= $total_buku ?>
            </h2>
        </div>

        <!-- TOTAL ANGGOTA -->
        <div class="bg-white rounded-3xl shadow-xl p-6 border-l-8 border-green-500 hover:scale-105 transition duration-300">
            <div class="text-5xl mb-4">👥</div>
            <p class="text-slate-500 text-sm uppercase tracking-wide">
                Total Anggota
            </p>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">
                <?= $total_anggota ?>
            </h2>
        </div>

        <!-- TOTAL PEMINJAMAN -->
        <div class="bg-white rounded-3xl shadow-xl p-6 border-l-8 border-purple-500 hover:scale-105 transition duration-300">
            <div class="text-5xl mb-4">🔄</div>
            <p class="text-slate-500 text-sm uppercase tracking-wide">
                Total Peminjaman
            </p>
            <h2 class="text-4xl font-bold text-slate-800 mt-2">
                <?= $total_pinjam ?>
            </h2>
        </div>

    </div>

    <!-- FOOTER INFO -->
    <div class="mt-10 bg-white rounded-3xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-slate-800 mb-2">
            📖 Sistem Informasi Perpustakaan
        </h3>
        <p class="text-slate-600 leading-relaxed">
            Dashboard ini digunakan untuk mengelola data buku, anggota,
            transaksi peminjaman, dan laporan perpustakaan secara mudah,
            cepat, dan efisien.
        </p>
    </div>

</div>

<!-- SWEET ALERT LOGIN BERHASIL -->
<?php if (isset($_GET['login']) && $_GET['login'] == 'success') : ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil!',
    text: 'Selamat datang, <?= $_SESSION['nama']; ?>',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php endif; ?>

</body>
</html>