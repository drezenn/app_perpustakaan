<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("
    SELECT b.judul, d.jumlah
    FROM detail_pinjaman d
    JOIN buku b ON d.id_buku = b.id_buku
    WHERE d.id_pinjam = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HEADER -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                📖 Detail Peminjaman
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Daftar buku yang dipinjam oleh anggota.
            </p>
        </div>

        <a href="index.php"
           class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-3 rounded-xl font-semibold transition">
            ← Kembali
        </a>
    </div>
</div>

<!-- TABLE -->
<div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-slate-100">
    <table class="w-full text-sm text-left">

        <thead class="bg-slate-800 text-white uppercase text-xs tracking-wider">
            <tr>
                <th class="px-6 py-4">No</th>
                <th class="px-6 py-4">Judul Buku</th>
                <th class="px-6 py-4">Jumlah</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-slate-100">
            <?php $no = 1; while($row = $result->fetch_assoc()) : ?>
            <tr class="hover:bg-slate-50 transition">
                <td class="px-6 py-4"><?= $no++ ?></td>
                <td class="px-6 py-4 font-semibold text-slate-800">
                    <?= $row['judul'] ?>
                </td>
                <td class="px-6 py-4">
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                        <?= $row['jumlah'] ?> Buku
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>

    </table>
</div>

<!-- INFO -->
<div class="mt-8 bg-white rounded-3xl shadow-lg p-6">
    <h3 class="text-lg font-bold text-slate-800 mb-2">
        📚 Informasi
    </h3>
    <p class="text-slate-600 text-sm leading-relaxed">
        Halaman ini menampilkan detail buku yang dipinjam dalam satu transaksi peminjaman.
    </p>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>