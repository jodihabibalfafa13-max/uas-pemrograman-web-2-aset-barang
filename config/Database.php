<?php
/**
 * Class Database
 * Bertanggung jawab untuk membuat koneksi ke MySQL menggunakan PDO.
 * Menerapkan konsep OOP: Encapsulation (properti koneksi bersifat private)
 */
class Database
{
    // ==== Ubah sesuai konfigurasi database yang sudah dibuat ====
    private string $host = "localhost";
    private string $db_name = "uas_asetbarang"; // sesuaikan dengan nama database Anda
    private string $username = "root";
    private string $password = "";
    private string $charset = "utf8mb4";
    // ==============================================================

    private ?PDO $conn = null;

    /**
     * Membuka koneksi PDO ke database.
     * Mengembalikan object PDO agar bisa dipakai oleh Model.
     */
    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ];
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            } catch (PDOException $e) {
                die("Koneksi database gagal: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
