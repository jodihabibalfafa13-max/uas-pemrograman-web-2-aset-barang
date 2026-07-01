<?php
/**
 * Entry point aplikasi.
 * Mengarahkan ke dashboard jika sudah login, atau ke halaman login jika belum.
 */
require_once __DIR__ . '/includes/session_check.php';

if (isLoggedIn()) {
    header("Location: views/dashboard.php");
} else {
    header("Location: views/login.php");
}
exit;
