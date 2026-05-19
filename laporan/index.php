<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php';

// Cek login admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// =========================
// TOTAL DATA
// =========================
$total_buku = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM buku")
);

$total_anggota = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM user WHERE role='anggota'")
);

$total_pinjam = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM peminjaman")
);

// =========================
// DATA LAPORAN + DENDA
// =========================
$tarif_denda = 5000; // Rp 5.000 per hari

$data = mysqli_query($conn, "
    SELECT 
        p.*,
        u.nama,
        b.judul
    FROM peminjaman p
    JOIN user u ON p.id_anggota = u.id_user
    JOIN detail_pinjaman d ON p.id_pinjam = d.id_pinjam
    JOIN buku b ON d.id_buku = b.id_buku
    ORDER BY p.id_pinjam DESC
");
?>

<style>
/* =========================
   PRINT STYLE
========================= */
@media print {

    /* Sembunyikan semua elemen */
    body * {
        visibility: hidden;
    }

    /* Tampilkan hanya area print */
    #print-area,
    #print-area * {
        visibility: visible;
    }

    /* Posisi area print */
    #print-area {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
        background: white;
        color: black;
        font-family: "Courier New", monospace;
        font-size: 12px;
        box-shadow: none !important;
        border: none !important;
        border-radius: 0 !important;
    }

    /* Sembunyikan elemen tertentu */
    .print-hidden {
        display: none !important;
    }

    /* Tabel print */
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
    }

    th, td {
        padding: 6px 4px;
        border-bottom: 1px dashed #999;
        text-align: left;
        vertical-align: top;
        color: black !important;
    }

    th {
        font-weight: bold;
        background: #f3f4f6 !important;
    }

    /* Hilangkan badge saat print */
    .status-badge {
        background: none !important;
        color: black !important;
        padding: 0 !important;
        border-radius: 0 !important;
    }

    /* Atur kertas */
    @page {
        size: A4 portrait;
        margin: 10mm;
    }
}
</style>

<!-- HEADER HALAMAN -->
<div class="mb-8 print-hidden">
    <div class="bg-white rounded-3xl shadow-xl p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                📊 Laporan Perpustakaan
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Rekap data buku, anggota, transaksi peminjaman, dan denda.
            </p>
        </div>

        <button onclick="window.print()"
            class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-105 transition duration-300">
            🖨️ Print Laporan
        </button>

    </div>
</div>

<!-- AREA PRINT -->
<div id="print-area" class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">

    <!-- HEADER -->
    <div class="p-6 border-b border-slate-100 text-center">
        <h2 class="text-2xl font-bold text-slate-800">
            PERPUSTAKAAN DIGITAL
        </h2>
        <p class="text-slate-500 text-sm mt-1">
            Laporan Transaksi Peminjaman
        </p>
        <p class="text-xs text-slate-400 mt-2">
            <?= date('d-m-Y H:i:s') ?>
        </p>
    </div>

    <!-- RINGKASAN -->
    <div class="p-6 border-b border-slate-100 text-sm text-slate-700 space-y-1">
        <p><strong>Total Buku:</strong> <?= $total_buku ?></p>
        <p><strong>Total Anggota:</strong> <?= $total_anggota ?></p>
        <p><strong>Total Peminjaman:</strong> <?= $total_pinjam ?></p>
        <p><strong>Tarif Denda:</strong> Rp <?= number_format($tarif_denda, 0, ',', '.') ?>/hari</p>
    </div>

    <!-- TABEL -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">

            <thead class="bg-slate-800 text-white uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Anggota</th>
                    <th class="px-6 py-4">Buku</th>
                    <th class="px-6 py-4">Tgl Pinjam</th>
                    <th class="px-6 py-4">Tgl Kembali</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Terlambat</th>
                    <th class="px-6 py-4">Denda</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                <?php
                $no = 1;
                $total_denda = 0;

                while ($d = mysqli_fetch_assoc($data)) :

                    // =========================
                    // HITUNG DENDA
                    // =========================
                    $hari_terlambat = 0;
                    $denda = 0;

                    if ($d['status'] == 'dipinjam') {
                        $today = date('Y-m-d');

                        if ($today > $d['tanggal_kembali']) {
                            $selisih = strtotime($today) - strtotime($d['tanggal_kembali']);
                            $hari_terlambat = floor($selisih / (60 * 60 * 24));
                            $denda = $hari_terlambat * $tarif_denda;
                        }
                    }

                    $total_denda += $denda;
                ?>
                <tr class="hover:bg-slate-50 transition duration-200">
                    <td class="px-6 py-4"><?= $no++ ?></td>

                    <td class="px-6 py-4 font-semibold text-slate-800">
                        <?= htmlspecialchars($d['nama']) ?>
                    </td>

                    <td class="px-6 py-4 text-slate-700">
                        <?= htmlspecialchars($d['judul']) ?>
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        <?= date('d-m-Y', strtotime($d['tanggal_pinjam'])) ?>
                    </td>

                    <td class="px-6 py-4 text-slate-600">
                        <?= date('d-m-Y', strtotime($d['tanggal_kembali'])) ?>
                    </td>

                    <td class="px-6 py-4">
                        <?php if ($d['status'] == 'dipinjam') : ?>
                            <span class="status-badge inline-flex items-center px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs font-bold">
                                📖 Dipinjam
                            </span>
                        <?php else : ?>
                            <span class="status-badge inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                ✅ Dikembalikan
                            </span>
                        <?php endif; ?>
                    </td>

                    <td class="px-6 py-4">
                        <?php if ($hari_terlambat > 0) : ?>
                            <?= $hari_terlambat ?> Hari
                        <?php else : ?>
                            -
                        <?php endif; ?>
                    </td>

                    <td class="px-6 py-4 font-bold text-red-600">
                        Rp <?= number_format($denda, 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>

            <!-- TOTAL DENDA -->
            <tfoot>
                <tr class="bg-slate-100">
                    <td colspan="7" class="px-6 py-4 text-right font-bold text-slate-800">
                        Total Denda
                    </td>
                    <td class="px-6 py-4 font-bold text-red-600">
                        Rp <?= number_format($total_denda, 0, ',', '.') ?>
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>

    <!-- FOOTER -->
    <div class="p-6 text-center border-t border-slate-100 text-xs text-slate-500 leading-relaxed">
        ========================================<br>
        Terima kasih telah menggunakan<br>
        Sistem Informasi Perpustakaan<br>
        ========================================
    </div>

</div>

<!-- INFORMASI -->
<div class="mt-8 bg-white rounded-3xl shadow-lg p-6 print-hidden">
    <h3 class="text-lg font-bold text-slate-800 mb-2">
        💰 Informasi Denda
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Denda keterlambatan dikenakan sebesar
        <strong>Rp <?= number_format($tarif_denda, 0, ',', '.') ?></strong>
        per hari untuk setiap buku yang belum dikembalikan melewati tanggal kembali.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>