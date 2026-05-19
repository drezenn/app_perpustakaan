<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-100 via-white to-indigo-100 flex items-center justify-center px-4">

    <!-- Card Login -->
    <div class="bg-white shadow-2xl rounded-3xl overflow-hidden max-w-4xl w-full grid md:grid-cols-2">

        <!-- Sisi Kiri (Ilustrasi) -->
        <div class="hidden md:flex flex-col items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-700 text-white p-10">

            <!-- Gambar -->
            <img
                src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png"
                alt="Library Illustration"
                class="w-52 mb-6 drop-shadow-lg"
            >

            <h1 class="text-3xl font-bold mb-3">PerpusApp</h1>
            <p class="text-center text-blue-100 leading-relaxed">
                Sistem Informasi Perpustakaan sederhana untuk
                mengelola data buku, anggota, dan peminjaman.
            </p>
        </div>

        <!-- Sisi Kanan (Form Login) -->
        <div class="p-8 md:p-12 flex flex-col justify-center">

            <!-- Header Mobile -->
            <div class="md:hidden text-center mb-6">
                <img
                    src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png"
                    alt="Library"
                    class="w-20 mx-auto mb-3"
                >
                <h1 class="text-2xl font-bold text-gray-800">PerpusApp</h1>
            </div>

            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                Selamat Datang 👋
            </h2>
            <p class="text-gray-500 mb-8">
                Silakan login untuk mengakses sistem perpustakaan.
            </p>

            <!-- Form -->
            <form method="POST" action="proses_login.php" class="space-y-5">

                <!-- Username -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Username
                    </label>
                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    >
                </div>

                <!-- Button -->
                <button
                    type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 rounded-xl font-semibold shadow-lg hover:shadow-xl hover:scale-[1.02] transition duration-300"
                >
                    Login
                </button>
            </form>

            <!-- Footer -->
            <p class="text-center text-sm text-gray-400 mt-8">
                © <?= date('Y') ?> PerpusApp. All rights reserved.
            </p>

        </div>
    </div>

    <!-- POPUP SWEETALERT -->
    <?php if (isset($_GET['pesan'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pesan = "<?= $_GET['pesan'] ?>";

            let title = 'Berhasil!';
            let text = '';
            let icon = 'success';

            switch (pesan) {
                case 'logout':
                    text = 'Logout berhasil.';
                    break;

                case 'login_gagal':
                    title = 'Login Gagal!';
                    text = 'Username atau password salah.';
                    icon = 'error';
                    break;

                case 'akses_ditolak':
                    title = 'Akses Ditolak!';
                    text = 'Silakan login terlebih dahulu.';
                    icon = 'warning';
                    break;
            }

            if (text !== '') {
                Swal.fire({
                    icon: icon,
                    title: title,
                    text: text,
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    </script>
    <?php endif; ?>

</body>
</html>