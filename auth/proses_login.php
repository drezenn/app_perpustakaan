<?php
session_start();
include __DIR__ . '/../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// ambil user dari DB
$query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
$user = mysqli_fetch_assoc($query);

if ($user) {

    if (password_verify($password, $user['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        // redirect berdasarkan role
        if($user['role'] == 'admin'){
            header("Location: ../dashboard/index.php?pesan=login");
        } else {
            header("Location: ../anggota/pinjam.php?pesan=login");
        }
        exit;

    } else {
        echo "Password salah!";
    }

} else {
    echo "Username tidak ditemukan!";
}