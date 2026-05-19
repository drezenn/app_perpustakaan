<?php
include __DIR__ . '/../config/koneksi.php';
include __DIR__ . '/../layout/header.php';

if(!isset($_SESSION['login']) || $_SESSION['role'] != 'admin'){
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM user WHERE id_user = '$id'")
);

if(isset($_POST['submit'])){

    $nama     = $_POST['nama'];
    $username = $_POST['username'];

    mysqli_query($conn, "
        UPDATE user SET
            nama = '$nama',
            username = '$username'
        WHERE id_user = '$id'
    ");

    header("Location: index.php");
    exit;
}
?>

<!-- HEADER HALAMAN -->
<div class="mb-8">
    <div class="bg-white rounded-3xl shadow-xl p-6">
        <h1 class="text-3xl font-bold text-slate-800">
            ✏️ Edit Anggota
        </h1>
        <p class="text-slate-500 text-sm mt-2">
            Ubah data anggota perpustakaan.
        </p>
    </div>
</div>

<!-- FORM -->
<div class="bg-white rounded-3xl shadow-xl p-8 max-w-3xl">

    <form method="POST" class="space-y-6">

        <!-- Nama -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Nama Lengkap
            </label>
            <input
                type="text"
                name="nama"
                value="<?= $data['nama'] ?>"
                required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Username -->
        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">
                Username
            </label>
            <input
                type="text"
                name="username"
                value="<?= $data['username'] ?>"
                required
                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- Tombol -->
        <div class="flex gap-3 pt-2">
            <button
                type="submit"
                name="submit"
                class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-xl font-semibold shadow hover:scale-105 transition"
            >
                💾 Simpan Perubahan
            </button>

            <a
                href="index.php"
                class="bg-slate-200 text-slate-700 px-6 py-3 rounded-xl font-semibold hover:bg-slate-300 transition"
            >
                ↩ Kembali
            </a>
        </div>

    </form>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>