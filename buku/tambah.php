<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php'; // Menggunakan sidebar yang sama seperti Dashboard

// Tidak perlu session_start() karena sudah ada di layout/header.php
if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

if(isset($_POST['submit'])){

    mysqli_query($conn, "INSERT INTO buku(judul, penulis, penerbit, tahun, stok) VALUES(
        '$_POST[judul]',
        '$_POST[penulis]',
        '$_POST[penerbit]',
        '$_POST[tahun]',
        '$_POST[stok]'
    )");

    // Redirect dengan popup sukses
    header("Location: index.php?pesan=tambah");
    exit;
}
?>

<!-- HEADER HALAMAN -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6">
        <h1 class="text-3xl font-bold text-slate-800">
            ➕ Tambah Buku
        </h1>
        <p class="text-slate-500 text-sm mt-2">
            Tambahkan koleksi buku baru ke dalam sistem perpustakaan.
        </p>
    </div>
</div>

<!-- FORM CARD -->
<div class="bg-white rounded-3xl shadow-xl p-8 max-w-4xl">

    <form method="POST" class="space-y-6">

        <!-- Judul Buku -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Judul Buku
            </label>
            <input
                type="text"
                name="judul"
                required
                placeholder="Masukkan judul buku"
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Penulis -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Penulis
            </label>
            <input
                type="text"
                name="penulis"
                required
                placeholder="Masukkan nama penulis"
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Penerbit -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Penerbit
            </label>
            <input
                type="text"
                name="penerbit"
                required
                placeholder="Masukkan nama penerbit"
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Tahun & Stok -->
        <div class="grid md:grid-cols-2 gap-6">

            <!-- Tahun Terbit -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Tahun Terbit
                </label>
                <input
                    type="number"
                    name="tahun"
                    required
                    placeholder="2026"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Stok Buku -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Stok Buku
                </label>
                <input
                    type="number"
                    name="stok"
                    required
                    placeholder="Jumlah stok"
                    class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex gap-3 pt-2">

            <!-- Simpan -->
            <button
                type="submit"
                name="submit"
                class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300"
            >
                💾 Simpan Buku
            </button>

            <!-- Kembali -->
            <a
                href="index.php"
                class="bg-slate-200 text-slate-700 px-6 py-3 rounded-xl font-semibold hover:bg-slate-300 transition"
            >
                ↩ Kembali
            </a>

        </div>

    </form>

</div>

<!-- INFORMASI -->
<div class="mt-8 bg-white rounded-3xl shadow-lg p-6 max-w-4xl">
    <h3 class="text-lg font-bold text-slate-800 mb-2">
        📚 Informasi
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Form ini digunakan untuk menambahkan data buku baru ke dalam sistem
        perpustakaan, termasuk judul, penulis, penerbit, tahun terbit, dan stok buku.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>