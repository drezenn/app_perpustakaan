<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php';

if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Tarif denda per hari
$tarif_denda = 1000;

$stmt = $conn->prepare("
    SELECT p.id_pinjam,
           p.tanggal_pinjam,
           p.tanggal_kembali,
           p.status,
           u.nama
    FROM peminjaman p
    JOIN user u ON p.id_anggota = u.id_user
    ORDER BY p.id_pinjam DESC
");

$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HEADER HALAMAN -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                📚 Data Peminjaman
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Kelola seluruh transaksi peminjaman buku perpustakaan.
            </p>
        </div>

        <a href="tambah.php"
           class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300">
            + Tambah Peminjaman
        </a>

    </div>
</div>

<!-- TABLE CARD -->
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <!-- TABLE HEAD -->
            <thead class="bg-slate-800 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Anggota</th>
                    <th class="px-6 py-4">Tanggal Pinjam</th>
                    <th class="px-6 py-4">Tanggal Kembali</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Terlambat</th>
                    <th class="px-6 py-4">Denda</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>

            <!-- TABLE BODY -->
            <tbody class="divide-y divide-slate-100">

                <?php
                $no = 1;

                while ($row = $result->fetch_assoc()) :

                    // ==========================
                    // HITUNG KETERLAMBATAN & DENDA
                    // ==========================
                    $hari_terlambat = 0;
                    $denda = 0;

                    if ($row['status'] == 'dipinjam') {
                        $today = date('Y-m-d');

                        if ($today > $row['tanggal_kembali']) {
                            $selisih = strtotime($today) - strtotime($row['tanggal_kembali']);
                            $hari_terlambat = floor($selisih / (60 * 60 * 24));
                            $denda = $hari_terlambat * $tarif_denda;
                        }
                    }
                ?>

                <tr class="hover:bg-slate-50 transition duration-200">

                    <!-- NO -->
                    <td class="px-6 py-4 text-slate-600 font-medium">
                        <?= $no++ ?>
                    </td>

                    <!-- NAMA -->
                    <td class="px-6 py-4">
                        <div class="font-semibold text-slate-800">
                            <?= htmlspecialchars($row['nama']) ?>
                        </div>
                    </td>

                    <!-- TANGGAL PINJAM -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?>
                    </td>

                    <!-- TANGGAL KEMBALI -->
                    <td class="px-6 py-4 text-slate-600">
                        <?= date('d-m-Y', strtotime($row['tanggal_kembali'])) ?>
                    </td>

                    <!-- STATUS -->
                    <td class="px-6 py-4">
                        <?php if ($row['status'] == 'dipinjam') : ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                📖 Dipinjam
                            </span>
                        <?php else : ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                ✅ Dikembalikan
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- TERLAMBAT -->
                    <td class="px-6 py-4">
                        <?php if ($hari_terlambat > 0) : ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold">
                                <?= $hari_terlambat ?> Hari
                            </span>
                        <?php else : ?>
                            <span class="text-slate-400">-</span>
                        <?php endif; ?>
                    </td>

                    <!-- DENDA -->
                    <td class="px-6 py-4">
                        <?php if ($denda > 0) : ?>
                            <span class="font-bold text-red-600">
                                Rp <?= number_format($denda, 0, ',', '.') ?>
                            </span>
                        <?php else : ?>
                            <span class="text-green-600 font-semibold">
                                Rp 0
                            </span>
                        <?php endif; ?>
                    </td>

                    <!-- AKSI -->
                    <td class="px-6 py-4">
                        <div class="flex justify-center gap-2 flex-wrap">

                            <!-- DETAIL -->
                            <a href="detail.php?id=<?= $row['id_pinjam'] ?>"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                👁️ Detail
                            </a>

                            <!-- KEMBALI -->
                            <?php if ($row['status'] == 'dipinjam') : ?>
                                <a href="kembali.php?id=<?= $row['id_pinjam'] ?>"
                                   onclick="return confirm('Tandai buku sudah dikembalikan?')"
                                   class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                    ↩ Kembali
                                </a>
                            <?php else : ?>
                                <span class="bg-slate-200 text-slate-500 px-4 py-2 rounded-lg text-xs font-semibold">
                                    Sudah Kembali
                                </span>
                            <?php endif; ?>

                            <!-- HAPUS -->
                            <a href="hapus.php?id=<?= $row['id_pinjam'] ?>"
                               onclick="return confirm('Yakin hapus data peminjaman?')"
                               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold shadow transition duration-200">
                                🗑️ Hapus
                            </a>

                        </div>
                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>
        </table>
    </div>

</div>

<!-- INFORMASI -->
<div class="mt-8 bg-white rounded-3xl shadow-lg p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-2">
        💰 Informasi Denda
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Denda keterlambatan dikenakan sebesar
        <strong>Rp 5.000 per hari</strong>.
        Jika buku belum dikembalikan dan melewati tanggal kembali,
        sistem akan menghitung denda secara otomatis.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>