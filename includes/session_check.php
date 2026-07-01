<?php
/**
 * Session Management
 * Memulai session dan memastikan hanya user yang sudah login
 * yang dapat mengakses halaman-halaman terproteksi.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header("Location: ../views/login.php?msg=silakan_login_terlebih_dahulu");
        exit;
    }
}
