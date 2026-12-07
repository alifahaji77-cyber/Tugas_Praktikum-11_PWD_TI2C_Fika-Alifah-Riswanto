<?php
session_start();

$error_message = '';

if (isset($_SESSION['user_id'])) {
    header("Location: data_anggota.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once 'koneksi.php';

    if (!isset($koneksi) || !$koneksi) {
        die("Koneksi database gagal. Periksa file koneksi.php.");
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $query = "SELECT id, password, nama_lengkap FROM users WHERE username = ? LIMIT 1";
    $stmt  = mysqli_prepare($koneksi, $query);

    if (!$stmt) {
        die('Gagal menyiapkan query login: ' . htmlspecialchars(mysqli_error($koneksi)));
    }

    mysqli_stmt_bind_param($stmt, "s", $username);

    if (!mysqli_stmt_execute($stmt)) {
        die('Gagal mengeksekusi query login: ' . htmlspecialchars(mysqli_stmt_error($stmt)));
    }

    mysqli_stmt_bind_result($stmt, $user_id, $password_hash, $nama_lengkap);
    $user_found = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($user_found && password_verify($password, $password_hash)) {
        session_regenerate_id(true);
        $_SESSION['user_id']      = $user_id;
        $_SESSION['username']     = $username;
        $_SESSION['nama_lengkap'] = $nama_lengkap;

        header("Location: data_anggota.php");
        exit();
    }

    $error_message = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Form Login</h1>

    <?php if ($error_message !== ''): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
    <?php endif; ?>

    <form action="login.php" method="post">
        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>