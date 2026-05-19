<?php
include __DIR__ . '/../config/koneksi.php';

session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['submit'])) {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek username sudah digunakan atau belum
    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");

    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        mysqli_query($conn, "
            INSERT INTO user VALUES(
                NULL,
                '$nama',
                '$username',
                '$password',
                'anggota'
            )
        ");

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Anggota</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-gradient-to-br from-gray-950 via-black to-gray-900 min-h-screen text-white">

<div class="max-w-3xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-4xl font-extrabold tracking-tight">
                Tambah Anggota
            </h1>
            <p class="text-gray-400 mt-2">
                Tambahkan data anggota baru ke sistem perpustakaan.
            </p>
        </div>

        <a href="index.php"
           class="inline-flex items-center gap-2 bg-white text-black px-5 py-3 rounded-2xl font-semibold hover:bg-gray-200 transition shadow-lg">
            <i data-feather="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>
    </div>

    <!-- Card Form -->
    <div class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden">

        <!-- Top Accent -->
        <div class="h-2 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500"></div>

        <div class="p-8">

            <!-- Error Message -->
            <?php if (isset($error)) : ?>
                <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-300 px-4 py-3 rounded-2xl">
                    <?= $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">

                <!-- Nama -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        Nama Lengkap
                    </label>
                    <div class="relative">
                        <i data-feather="user"
                           class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"></i>
                        <input type="text"
                               name="nama"
                               required
                               placeholder="Masukkan nama lengkap"
                               class="w-full pl-12 pr-4 py-3 bg-black/40 border border-gray-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>
                </div>

                <!-- Username -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        Username
                    </label>
                    <div class="relative">
                        <i data-feather="at-sign"
                           class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"></i>
                        <input type="text"
                               name="username"
                               required
                               placeholder="Masukkan username"
                               class="w-full pl-12 pr-4 py-3 bg-black/40 border border-gray-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-300">
                        Password
                    </label>
                    <div class="relative">
                        <i data-feather="lock"
                           class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-500"></i>
                        <input type="password"
                               name="password"
                               required
                               placeholder="Masukkan password"
                               class="w-full pl-12 pr-4 py-3 bg-black/40 border border-gray-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                    </div>
                </div>

                <!-- Info Role -->
                <div class="bg-blue-500/10 border border-blue-500/20 rounded-2xl px-4 py-3">
                    <p class="text-sm text-blue-300">
                        Role akun akan otomatis diset sebagai <strong>Anggota</strong>.
                    </p>
                </div>

                <!-- Submit -->
                <button type="submit"
                        name="submit"
                        class="w-full bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 py-3.5 rounded-2xl font-bold text-white hover:scale-[1.02] transition duration-300 shadow-lg shadow-purple-900/40">
                    Simpan Anggota
                </button>

            </form>
        </div>
    </div>
</div>

<script>
    feather.replace();
</script>

</body>
</html>