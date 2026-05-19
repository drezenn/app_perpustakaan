<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current = $_SERVER['REQUEST_URI'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PerpusApp</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen flex">

<!-- SIDEBAR -->
<div class="w-72 bg-slate-900 text-white shadow-2xl min-h-screen p-6">

    <!-- Logo -->
    <div class="mb-10">
        <h1 class="text-3xl font-extrabold tracking-wide">
            📚 PerpusApp
        </h1>
        <p class="text-slate-400 text-sm mt-2">
            Sistem Informasi Perpustakaan
        </p>
    </div>

    <!-- Menu -->
    <nav class="space-y-3">

        <a href="../dashboard/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition
           <?= strpos($current, '/dashboard/') !== false ? 'bg-blue-600 shadow-lg' : 'text-slate-300 hover:bg-slate-800' ?>">
            🏠 Dashboard
        </a>

        <a href="../buku/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition
           <?= strpos($current, '/buku/') !== false ? 'bg-blue-600 shadow-lg' : 'text-slate-300 hover:bg-slate-800' ?>">
            📚 Buku
        </a>

        <a href="../anggota/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition
           <?= strpos($current, '/anggota/') !== false ? 'bg-blue-600 shadow-lg' : 'text-slate-300 hover:bg-slate-800' ?>">
            👥 Anggota
        </a>

        <a href="../peminjaman/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition
           <?= strpos($current, '/peminjaman/') !== false ? 'bg-blue-600 shadow-lg' : 'text-slate-300 hover:bg-slate-800' ?>">
            🔄 Peminjaman
        </a>

        <a href="../laporan/index.php"
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition
           <?= strpos($current, '/laporan/') !== false ? 'bg-blue-600 shadow-lg' : 'text-slate-300 hover:bg-slate-800' ?>">
            📊 Laporan
        </a>

    </nav>
</div>

<!-- CONTENT -->
<div class="flex-1 p-8">