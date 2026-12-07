<?php
require_once "koneksi.php";

// 1. Harus POST dan tombol login ditekan
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['login'])) {
    header("Location: login.php");
    exit();
}

// 2. Validasi input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = "Username dan password harus diisi.";
    header("Location: login.php");
    exit();
}

// 3. cari user berdasarkan username
    $query = "SELECT id, username, password, nama_lengkap FROM users WHERE username = ? ";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_bind_result($stmt);
    $user = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    // 4. Verifikasi password
    if ($user && password_verify($password, $user['password'])) {
        // Login berhasil
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        header("Location: data_anggota.php");
        exit();
    } else {
        //Login gagal
        $_SESSION['login_error'] = "Username atau password salah.";
        header("Location: login.php");
        exit();
    }