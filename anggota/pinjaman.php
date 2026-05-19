<?php
include __DIR__ . '/../config/koneksi.php';

session_start();

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'anggota'){
    header("Location: ../auth/login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$buku = mysqli_query($conn,"
SELECT * FROM buku
WHERE stok > 0
");

if(isset($_POST['submit'])){

    mysqli_query($conn,"
    INSERT INTO peminjaman VALUES(
        NULL,
        '$id_user',
        '$_POST[tanggal_pinjam]',
        '$_POST[tanggal_kembali]',
        'dipinjam'
    )
    ");

    $id_pinjam = mysqli_insert_id($conn);

    mysqli_query($conn,"
    INSERT INTO detail_pinjaman VALUES(
        NULL,
        '$id_pinjam',
        '$_POST[id_buku]',
        1
    )
    ");

    mysqli_query($conn,"
    UPDATE buku
    SET stok = stok - 1
    WHERE id_buku='$_POST[id_buku]'
    ");

    header("Location: pinjam.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<title>Pinjam Buku</title>
</head>

<body class="bg-[#0b0b0b] text-white min-h-screen">

<div class="max-w-2xl mx-auto py-10 px-5">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-3xl font-bold">
                Pinjam Buku
            </h1>

            <p class="text-gray-400 mt-1">
                Silahkan pinjam buku perpustakaan
            </p>
        </div>

        <a href="pinjam.php"
        class="bg-white text-black px-5 py-2 rounded-xl font-semibold hover:bg-gray-300 transition">
            Riwayat
        </a>

    </div>

    <!-- FORM -->
    <div class="bg-[#111111] border border-gray-800 rounded-2xl p-8">

        <form method="POST" class="space-y-5">

            <!-- PILIH BUKU -->
            <div>

                <label class="block mb-2 text-sm text-gray-300">
                    Pilih Buku
                </label>

                <select name="id_buku"
                required
                class="w-full bg-black border border-gray-700 rounded-xl p-3">

                    <?php while($b = mysqli_fetch_assoc($buku)) : ?>

                    <option value="<?= $b['id_buku'] ?>">
                        <?= $b['judul'] ?> | Stok : <?= $b['stok'] ?>
                    </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <!-- TANGGAL PINJAM -->
            <div>

                <label class="block mb-2 text-sm text-gray-300">
                    Tanggal Pinjam
                </label>

                <input type="date"
                name="tanggal_pinjam"
                required
                class="w-full bg-black border border-gray-700 rounded-xl p-3">

            </div>

            <!-- TANGGAL KEMBALI -->
            <div>

                <label class="block mb-2 text-sm text-gray-300">
                    Tanggal Kembali
                </label>

                <input type="date"
                name="tanggal_kembali"
                required
                class="w-full bg-black border border-gray-700 rounded-xl p-3">

            </div>

            <!-- BUTTON -->
            <button type="submit"
            name="submit"
            class="w-full bg-white text-black py-3 rounded-xl font-bold hover:bg-gray-300 transition">
                Pinjam Buku
            </button>

        </form>

    </div>

</div>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'login') : ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Login Berhasil!',
    text: 'Selamat datang, <?= addslashes($_SESSION['nama']) ?>',
    showConfirmButton: false,
    timer: 2000
});
</script>
<?php endif; ?>

</body>
</html>