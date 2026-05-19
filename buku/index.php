<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php'; // Sidebar dan layout utama tetap menggunakan desain PerpusApp

// SEARCH
$keyword = $_GET['search'] ?? '';

if ($keyword != '') {
    $data = mysqli_query($conn, "
        SELECT * FROM buku
        WHERE judul LIKE '%$keyword%'
        OR penulis LIKE '%$keyword%'
        OR penerbit LIKE '%$keyword%'
        OR tahun LIKE '%$keyword%'
    ");
} else {
    $data = mysqli_query($conn, "SELECT * FROM buku");
}
?>

<!-- HEADER HALAMAN -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                📚 Data Buku
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Kelola semua koleksi buku yang tersedia di perpustakaan.
            </p>
        </div>

        <a href="tambah.php"
           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300">
            + Tambah Buku
        </a>

    </div>
</div>

<!-- SEARCH FORM -->
<div class="bg-white rounded-3xl shadow-lg p-6 mb-6">
    <form method="GET" class="flex flex-col md:flex-row gap-3">

        <input
            type="text"
            name="search"
            value="<?= htmlspecialchars($keyword) ?>"
            placeholder="🔍 Cari judul, penulis, penerbit, atau tahun..."
            class="flex-1 border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition">
            Cari
        </button>

        <a
            href="index.php"
            class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-6 py-3 rounded-xl font-semibold transition text-center">
            Reset
        </a>

    </form>
</div>

<!-- TABLE CARD -->
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <!-- TABLE HEAD -->
            <thead class="bg-slate-800 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Judul Buku</th>
                    <th class="px-6 py-4">Penulis</th>
                    <th class="px-6 py-4">Penerbit</th>
                    <th class="px-6 py-4">Tahun</th>
                    <th class="px-6 py-4">Stok</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- TABLE BODY -->
            <tbody class="divide-y divide-slate-100">

                <?php
                $no = 1;
                while($d = mysqli_fetch_assoc($data)) :
                ?>

                <tr class="hover:bg-slate-50 transition duration-200">

                    <!-- NOMOR -->
                    <td class="px-6 py-4 text-slate-600 font-medium">
                        <?= $no++ ?>
                    </td>

                    <!-- JUDUL -->
                    <td class="px-6 py-4">
                        <div class="font-semibold text-slate-800">
                            <?= $d['judul'] ?>
                        </div>
                    </td>

                    <!-- PENULIS -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= $d['penulis'] ?>
                    </td>

                    <!-- PENERBIT -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= $d['penerbit'] ?>
                    </td>

                    <!-- TAHUN -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= $d['tahun'] ?>
                    </td>

                    <!-- STOK -->
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                            <?= $d['stok'] ?> Buku
                        </span>
                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="edit.php?id=<?= $d['id_buku'] ?>"
                               class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                ✏️ Edit
                            </a>

                            <!-- HAPUS -->
                            <a href="hapus.php?id=<?= $d['id_buku'] ?>"
                               onclick="return confirm('Yakin hapus data?')"
                               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                🗑️ Hapus
                            </a>

                        </div>
                    </td>

                </tr>

                <?php endwhile; ?>

                <?php if(mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-slate-400">
                        Tidak ada data yang ditemukan.
                    </td>
                </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

<!-- FOOTER INFO -->
<div class="mt-8 bg-white rounded-3xl shadow-lg p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-2">
        📖 Informasi
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Halaman ini digunakan untuk mengelola data buku perpustakaan, termasuk menambah,
        mencari, mengubah, dan menghapus koleksi buku yang tersedia.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>