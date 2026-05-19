<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$data = mysqli_query($conn, "
    SELECT * FROM user
    WHERE role='anggota'
");
?>

<!-- HEADER HALAMAN -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                👥 Data Anggota
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Kelola semua data anggota perpustakaan.
            </p>
        </div>

        <a href="tambah.php"
           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300">
            + Tambah Anggota
        </a>

    </div>
</div>

<!-- TABLE CARD -->
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <!-- TABLE HEAD -->
            <thead class="bg-slate-800 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama</th>
                    <th class="px-6 py-4">Username</th>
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

                    <!-- NAMA -->
                    <td class="px-6 py-4">
                        <div class="font-semibold text-slate-800">
                            <?= $d['nama'] ?>
                        </div>
                    </td>

                    <!-- USERNAME -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= $d['username'] ?>
                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2">

                            <!-- EDIT -->
                            <a href="edit.php?id=<?= $d['id_user'] ?>"
                               class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                ✏️ Edit
                            </a>

                            <!-- HAPUS -->
                            <a href="hapus.php?id=<?= $d['id_user'] ?>"
                               onclick="return confirm('Yakin hapus anggota?')"
                               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                🗑️ Hapus
                            </a>

                        </div>
                    </td>

                </tr>

                <?php endwhile; ?>

                <?php if(mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                        Belum ada data anggota.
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
        👥 Informasi
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Halaman ini digunakan untuk mengelola data anggota perpustakaan,
        termasuk menambah, mengubah, dan menghapus data anggota.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>