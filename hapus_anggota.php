<?php
require_once "koneksi.php";

// Mengambil ID anggota
$id = $_POST['id'];

// Memeriksa ID
// if (!isset($id) || !ctype_digit((string) $id)) {
//     die("ID anggota tidak valid.");
// }[cite: 9]

// Membuat query DELETE
$query = "DELETE FROM anggota WHERE id = ?";

// Menyiapkan prepared statement
$stmt = mysqli_prepare($koneksi, $query);

// Mengikat parameter
mysqli_stmt_bind_param($stmt, "i", $id);

// Menjalankan query DELETE
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_stmt_error($stmt));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Hapus Anggota</title>
</head>
<body>
    <h2>Konfirmasi Hapus Anggota</h2>
    <p>Apakah Anda yakin ingin menghapus anggota berikut?</p>
    <p>
        <strong>No. Anggota:</strong> <?= htmlspecialchars($data['no_anggota']); ?><br>
        <strong>Nama Lengkap:</strong> <?= htmlspecialchars($data['nama_lengkap']); ?>
    </p>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= (int) $data['id']; ?>">
        <button type="submit" name="konfirmasi_hapus">Ya, Hapus</button>
        <a href="data_anggota.php">Batal</a>
    </form>
</body>
</html>