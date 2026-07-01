<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Class User
 * Model untuk tabel `users`.
 * Menerapkan OOP: Encapsulation (properti private + getter/setter),
 * dan memisahkan logika akses data (Model) dari tampilan (View).
 */
class User
{
    private PDO $db;
    private string $table = "users";

    // Properti entitas user
    private ?int $id = null;
    private string $namaLengkap = "";
    private string $username = "";
    private string $password = "";

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ---------- Getter & Setter (Encapsulation) ----------
    public function setNamaLengkap(string $nama): void { $this->namaLengkap = trim($nama); }
    public function setUsername(string $username): void { $this->username = trim($username); }
    public function setPassword(string $password): void { $this->password = $password; }
    public function getId(): ?int { return $this->id; }
    public function getNamaLengkap(): string { return $this->namaLengkap; }
    public function getUsername(): string { return $this->username; }

    /**
     * Mengecek apakah username sudah terdaftar.
     */
    public function isUsernameExists(string $username): bool
    {
        $query = "SELECT id FROM {$this->table} WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Registrasi user baru. Password di-hash dengan password_hash().
     */
    public function register(): bool
    {
        $query = "INSERT INTO {$this->table} (nama_lengkap, username, password)
                  VALUES (:nama_lengkap, :username, :password)";
        $stmt = $this->db->prepare($query);

        $hashedPassword = password_hash($this->password, PASSWORD_DEFAULT);

        $stmt->bindParam(':nama_lengkap', $this->namaLengkap);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $hashedPassword);

        return $stmt->execute();
    }

    /**
     * Melakukan proses login: mengecek username & password.
     * Mengembalikan data user (array) jika berhasil, atau null jika gagal.
     */
    public function login(string $username, string $password): ?array
    {
        $query = "SELECT id, nama_lengkap, username, password FROM {$this->table} WHERE username = :username LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return null;
    }
}
