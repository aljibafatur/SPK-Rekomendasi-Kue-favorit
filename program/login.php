<?php
require 'config.php';
require 'includes/auth.php';

if (is_login()) {
    if (get_role() === 'penjual') {
        header('Location: ' . BASE_URL . '/penjual/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/pembeli/index.php');
    }
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'penjual') {
            header('Location: ' . BASE_URL . '/penjual/dashboard.php');
        } else {
            header('Location: ' . BASE_URL . '/pembeli/index.php');
        }
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}

if (isset($_GET['err']) && $_GET['err'] === 'akses_ditolak') {
    $error = 'Anda tidak memiliki akses ke halaman tersebut.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - SPK Rekomendasi Kue Favorit</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>🍰 SPK Kue Favorit</h1>
        <p class="subtitle">Sistem Pendukung Keputusan Pemlihaan Kue Favorit - Metode Weighted Product</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= safe($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Masuk</button>
        </form>

        <p style="text-align:center; margin: 14px 0 0; font-size:14px;">
            Belum punya akun? <a href="register.php">Daftar sebagai Pembeli</a>
        </p>

        
</body>
</html>
<?php
function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
