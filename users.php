<?php
require_once "auth.php";
require_once "koneksi.php";

if (!isset($koneksi) || !$koneksi) {
    die("Koneksi database gagal. Periksa file koneksi.php.");
}

$query  = "SELECT id, username, nama_lengkap, created_at FROM users ORDER BY id ASC";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query failed: " . htmlspecialchars(mysqli_error($koneksi)));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>Data Users</h2>
    <p>
        <a href="data_anggota.php">Data Anggota</a> |
        <a href="logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th>Dibuat Pada</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo (int) $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Belum ada data user.</td>
            </tr>
        <?php endif; ?>
    </table>

    <?php mysqli_free_result($result); ?>
</body>
</html>