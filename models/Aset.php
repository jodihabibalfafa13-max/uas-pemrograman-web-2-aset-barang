<?php
require_once __DIR__ . '/../config/Database.php';

/**
 * Class Aset
 * Model untuk tabel `aset_barang`.
 * Menerapkan konsep OOP penuh: Encapsulation (properti private + getter/setter),
 * dan menjadi satu-satunya class yang berkomunikasi langsung dengan database
 * untuk data aset barang (prinsip Single Responsibility).
 */
class Aset
{
    private PDO $db;
    private string $table = "aset_barang";

    // ---------- Properti entitas (Encapsulation) ----------
    private string $id = "";
    private string $namaBarang = "";
    private string $kodeAset = "";
    private string $kategoriAset = "";
    private string $lokasi = "";
    private int $jumlah = 1;
    private string $kondisi = "Baik";
    private string $tanggalPerolehan = "";
    private string $statusAset = "Aktif";
    private ?string $fotoAset = null;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // ---------- Setter ----------
    public function setId(string $id): void { $this->id = trim($id); }
    public function setNamaBarang(string $v): void { $this->namaBarang = trim($v); }
    public function setKodeAset(string $v): void { $this->kodeAset = trim($v); }
    public function setKategoriAset(string $v): void { $this->kategoriAset = trim($v); }
    public function setLokasi(string $v): void { $this->lokasi = trim($v); }
    public function setJumlah(int $v): void { $this->jumlah = $v; }
    public function setKondisi(string $v): void { $this->kondisi = trim($v); }
    public function setTanggalPerolehan(string $v): void { $this->tanggalPerolehan = trim($v); }
    public function setStatusAset(string $v): void { $this->statusAset = trim($v); }
    public function setFotoAset(?string $v): void { $this->fotoAset = $v; }

    // ---------- Getter ----------
    public function getId(): string { return $this->id; }

    /**
     * READ - Ambil semua data, mendukung pencarian (searching) berdasarkan
     * kata kunci pada beberapa kolom sekaligus.
     */
    public function getAll(string $keyword = ""): array
    {
        $query = "SELECT * FROM {$this->table}";
        $params = [];

        if ($keyword !== "") {
            $query .= " WHERE id LIKE :kw1 OR nama_barang LIKE :kw2 OR kode_aset LIKE :kw3
                        OR kategori_aset LIKE :kw4 OR lokasi LIKE :kw5 OR status_aset LIKE :kw6";
            $likeKeyword = "%{$keyword}%";
            $params[':kw1'] = $likeKeyword;
            $params[':kw2'] = $likeKeyword;
            $params[':kw3'] = $likeKeyword;
            $params[':kw4'] = $likeKeyword;
            $params[':kw5'] = $likeKeyword;
            $params[':kw6'] = $likeKeyword;
        }

        $query .= " ORDER BY tanggal_input DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * READ - Ambil satu data berdasarkan id (untuk form edit).
     */
    public function getById(string $id): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $data = $stmt->fetch();
        return $data ?: null;
    }

    /**
     * Mengecek apakah id (NIM) sudah dipakai, dipakai saat tambah data baru.
     */
    public function isIdExists(string $id): bool
    {
        $query = "SELECT id FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * CREATE - Simpan data aset baru.
     */
    public function create(): bool
    {
        $query = "INSERT INTO {$this->table}
                  (id, nama_barang, kode_aset, kategori_aset, lokasi, jumlah, kondisi, tanggal_perolehan, status_aset, foto_aset)
                  VALUES
                  (:id, :nama_barang, :kode_aset, :kategori_aset, :lokasi, :jumlah, :kondisi, :tanggal_perolehan, :status_aset, :foto_aset)";
        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            ':id'                => $this->id,
            ':nama_barang'       => $this->namaBarang,
            ':kode_aset'         => $this->kodeAset,
            ':kategori_aset'     => $this->kategoriAset,
            ':lokasi'            => $this->lokasi,
            ':jumlah'            => $this->jumlah,
            ':kondisi'           => $this->kondisi,
            ':tanggal_perolehan' => $this->tanggalPerolehan,
            ':status_aset'       => $this->statusAset,
            ':foto_aset'         => $this->fotoAset,
        ]);
    }

    /**
     * UPDATE - Perbarui data aset berdasarkan id.
     * Jika $updateFile false, kolom foto_aset tidak ikut di-update
     * (dipakai saat admin tidak mengunggah file baru).
     */
    public function update(bool $updateFile = true): bool
    {
        $query = "UPDATE {$this->table} SET
                    nama_barang = :nama_barang,
                    kode_aset = :kode_aset,
                    kategori_aset = :kategori_aset,
                    lokasi = :lokasi,
                    jumlah = :jumlah,
                    kondisi = :kondisi,
                    tanggal_perolehan = :tanggal_perolehan,
                    status_aset = :status_aset";

        if ($updateFile) {
            $query .= ", foto_aset = :foto_aset";
        }

        $query .= " WHERE id = :id";

        $stmt = $this->db->prepare($query);

        $params = [
            ':nama_barang'       => $this->namaBarang,
            ':kode_aset'         => $this->kodeAset,
            ':kategori_aset'     => $this->kategoriAset,
            ':lokasi'            => $this->lokasi,
            ':jumlah'            => $this->jumlah,
            ':kondisi'           => $this->kondisi,
            ':tanggal_perolehan' => $this->tanggalPerolehan,
            ':status_aset'       => $this->statusAset,
            ':id'                => $this->id,
        ];

        if ($updateFile) {
            $params[':foto_aset'] = $this->fotoAset;
        }

        return $stmt->execute($params);
    }

    /**
     * DELETE - Hapus data berdasarkan id.
     */
    public function delete(string $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Statistik ringkas untuk dashboard.
     */
    public function getStatistik(): array
    {
        $total = $this->db->query("SELECT COUNT(*) AS jml FROM {$this->table}")->fetch()['jml'];
        $aktif = $this->db->query("SELECT COUNT(*) AS jml FROM {$this->table} WHERE status_aset = 'Aktif'")->fetch()['jml'];
        $perbaikan = $this->db->query("SELECT COUNT(*) AS jml FROM {$this->table} WHERE status_aset = 'Dalam Perbaikan'")->fetch()['jml'];
        $tidakAktif = $this->db->query("SELECT COUNT(*) AS jml FROM {$this->table} WHERE status_aset = 'Tidak Aktif'")->fetch()['jml'];

        return [
            'total'       => $total,
            'aktif'       => $aktif,
            'perbaikan'   => $perbaikan,
            'tidak_aktif' => $tidakAktif,
        ];
    }

    /**
     * Data untuk laporan (Report Data), mendukung filter status & kategori.
     */
    public function getLaporan(string $status = "", string $kategori = ""): array
    {
        $query = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if ($status !== "") {
            $query .= " AND status_aset = :status";
            $params[':status'] = $status;
        }
        if ($kategori !== "") {
            $query .= " AND kategori_aset = :kategori";
            $params[':kategori'] = $kategori;
        }

        $query .= " ORDER BY tanggal_perolehan ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
