<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../models/User.php';

/**
 * Class AuthController
 * Mengatur logika (business logic) untuk Login, Registrasi, dan Logout.
 * Controller memanggil Model (User) dan mengarahkan ke View yang sesuai.
 */
class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Proses registrasi akun baru.
     */
    public function register(array $post): void
    {
        $namaLengkap     = $post['nama_lengkap'] ?? '';
        $username        = $post['username'] ?? '';
        $password        = $post['password'] ?? '';
        $konfirmasiPass  = $post['konfirmasi_password'] ?? '';

        $errors = [];

        // ---- Validasi data ----
        if (empty($namaLengkap)) {
            $errors[] = "Nama lengkap wajib diisi.";
        }
        if (empty($username) || strlen($username) < 4) {
            $errors[] = "Username minimal 4 karakter.";
        }
        if (empty($password) || strlen($password) < 6) {
            $errors[] = "Password minimal 6 karakter.";
        }
        if ($password !== $konfirmasiPass) {
            $errors[] = "Konfirmasi password tidak sama.";
        }
        if (empty($errors) && $this->userModel->isUsernameExists($username)) {
            $errors[] = "Username sudah digunakan, silakan pilih username lain.";
        }

        if (!empty($errors)) {
            $_SESSION['register_errors'] = $errors;
            header("Location: ../views/register.php");
            exit;
        }

        $this->userModel->setNamaLengkap($namaLengkap);
        $this->userModel->setUsername($username);
        $this->userModel->setPassword($password);

        if ($this->userModel->register()) {
            header("Location: ../views/login.php?msg=registrasi_berhasil_silakan_login");
        } else {
            $_SESSION['register_errors'] = ["Registrasi gagal, silakan coba lagi."];
            header("Location: ../views/register.php");
        }
        exit;
    }

    /**
     * Proses login & pembuatan session.
     */
    public function login(array $post): void
    {
        $username = $post['username'] ?? '';
        $password = $post['password'] ?? '';

        if (empty($username) || empty($password)) {
            $_SESSION['login_error'] = "Username dan password wajib diisi.";
            header("Location: ../views/login.php");
            exit;
        }

        $user = $this->userModel->login($username, $password);

        if ($user) {
            // Session management untuk otentikasi
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['username']      = $user['username'];
            $_SESSION['nama_lengkap']  = $user['nama_lengkap'];
            $_SESSION['login_time']    = time();

            header("Location: ../views/dashboard.php");
        } else {
            $_SESSION['login_error'] = "Username atau password salah.";
            header("Location: ../views/login.php");
        }
        exit;
    }

    /**
     * Logout: hancurkan session.
     */
    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header("Location: ../views/login.php?msg=anda_telah_logout");
        exit;
    }
}
