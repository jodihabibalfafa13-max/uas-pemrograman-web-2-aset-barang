<?php
require_once __DIR__ . '/../includes/session_check.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit;
}

$loginError = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

$msg = $_GET['msg'] ?? '';
$msgMap = [
    'registrasi_berhasil_silakan_login' => 'Registrasi berhasil! Silakan login.',
    'anda_telah_logout'                 => 'Anda telah logout.',
    'silakan_login_terlebih_dahulu'     => 'Silakan login terlebih dahulu.',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Manajemen Aset Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-icon">&#128100;</div>
        <h2 class="auth-title">Sistem Manajemen Aset Barang</h2>
        <p class="auth-subtitle">Silakan login untuk melanjutkan</p>

        <?php if ($loginError): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>

        <?php if ($msg && isset($msgMap[$msg])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msgMap[$msg]) ?></div>
        <?php endif; ?>

        <form action="../controllers/process_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <p class="auth-footer">Belum punya akun? <a href="register.php" style="color:var(--primary); font-weight:600;">Registrasi</a></p>
    </div>
</div>
</body>
</html>
