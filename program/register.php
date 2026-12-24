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
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';
    $role = ($_POST['role'] ?? 'pembeli') === 'penjual' ? 'penjual' : 'pembeli';
    $kodeAkses = trim($_POST['kode_akses'] ?? '');

    if ($username === '' || $nama_lengkap === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (strlen($username) < 4) {
        $error = 'Username minimal 4 karakter.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $konfirmasi) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif ($role === 'penjual' && $kodeAkses !== KODE_REGISTRASI_PENJUAL) {
        $error = 'Kode akses Penjual salah. Hubungi admin untuk mendapatkan kode yang benar.';
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $cek = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($cek) > 0) {
            $error = 'Username sudah digunakan, silakan pilih username lain.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt2 = mysqli_prepare($conn, "INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, 'ssss', $username, $hash, $nama_lengkap, $role);

            if (mysqli_stmt_execute($stmt2)) {
                $labelRole = $role === 'penjual' ? 'Penjual' : 'Pembeli';
                $success = "Registrasi sebagai $labelRole berhasil! Silakan login menggunakan akun barumu.";
            } else {
                $error = 'Registrasi gagal, silakan coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Akun - SPK Rekomendasi Kue Favorit</title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="login-page">
    <div class="login-box">
        <h1>🍰 Daftar Akun</h1>
        <p class="subtitle">Buat akun baru untuk mengakses sistem</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= safe($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= safe($success) ?></div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <form method="POST" action="" id="formRegister">
            <div class="form-group">
                <label>Daftar sebagai</label>
                <select name="role" id="roleSelect">
                    <option value="pembeli" <?= ($_POST['role'] ?? '') === 'pembeli' ? 'selected' : '' ?>>Pembeli</option>
                    <option value="penjual" <?= ($_POST['role'] ?? '') === 'penjual' ? 'selected' : '' ?>>Penjual</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" required value="<?= safe($_POST['nama_lengkap'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required minlength="4" value="<?= safe($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" required minlength="6">
            </div>
            <div class="form-group" id="groupKodeAkses" style="display:none">
                <label>Kode Akses Penjual</label>
                <input type="text" name="kode_akses" value="<?= safe($_POST['kode_akses'] ?? '') ?>">
                <small style="color:var(--muted)">Wajib diisi untuk mendaftar sebagai Penjual. Dapatkan kode dari admin.</small>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%">Daftar</button>
        </form>
        <script>
            const roleSelect = document.getElementById('roleSelect');
            const groupKode = document.getElementById('groupKodeAkses');
            function toggleKode() {
                groupKode.style.display = roleSelect.value === 'penjual' ? 'block' : 'none';
            }
            roleSelect.addEventListener('change', toggleKode);
            toggleKode();
        </script>
        <?php endif; ?>

        <div class="role-info">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </div>
    </div>
</body>
</html>
<?php
function safe($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
