<?php
// JALANKAN SEKALI SAJA lewat browser, lalu HAPUS file ini!
require_once "koneksi.php";

if (!isset($koneksi) || !$koneksi) {
    die("Koneksi database gagal. Periksa file koneksi.php.");
}

$username     = "admin";
$password     = "admin123"; // ganti sesuai keinginan
$nama_lengkap = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)
          ON DUPLICATE KEY UPDATE password = VALUES(password), nama_lengkap = VALUES(nama_lengkap)";

$stmt = mysqli_prepare($koneksi, $query);
if (!$stmt) {
    die("Gagal menyiapkan query: " . htmlspecialchars(mysqli_error($koneksi)));
}

mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "User '" . htmlspecialchars($username) . "' berhasil dibuat/diperbarui. Sekarang Anda dapat menghapus file ini untuk alasan keamanan.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);