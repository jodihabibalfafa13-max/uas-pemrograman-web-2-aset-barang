<?php
require_once __DIR__ . '/../includes/session_check.php';
require_once __DIR__ . '/../models/Aset.php';

/**
 * Class AsetController
 * Mengatur logika CRUD, pencarian (searching), validasi data,
 * dan penanganan upload file untuk data Aset Barang.
 */
class AsetController
{
    private Aset $model;
    private string $uploadDir;

    public function __construct()
    {
        $this->model = new Aset();
        $this->uploadDir = __DIR__ . '/../uploads/';
    }

    /** Ambil semua data (dipakai oleh halaman dashboard/list) */
    public function getAll(string $keyword = ""): array
    {
        return $this->model->getAll($keyword);
    }

    public function getById(string $id): ?array
    {
        return $this->model->getById($id);
    }

    public function getStatistik(): array
    {
        return $this->model->getStatistik();
    }

    /**
     * Validasi data input form (dipakai untuk tambah & edit).
     * Mengembalikan array pesan error, kosong berarti valid.
     */
    private function validate(array $post, bool $isCreate): array
    {
        $errors = [];

        if ($isCreate && empty($post['id'])) {
            $errors[] = "NIM/ID wajib diisi.";
        }
        if (empty($post['nama_barang'])) {
            $errors[] = "Nama barang wajib diisi.";
        }
        if (empty($post['kode_aset'])) {
            $errors[] = "Kode aset wajib diisi.";
        }
        if (empty($post['kategori_aset'])) {
            $errors[] = "Kategori aset wajib dipilih.";
        }
        if (empty($post['lokasi'])) {
            $errors[] = "Lokasi wajib diisi.";
        }
        if (!isset($post['jumlah']) || !is_numeric($post['jumlah']) || (int)$post['jumlah'] < 1) {
            $errors[] = "Jumlah harus berupa angka minimal 1.";
        }
        if (empty($post['kondisi'])) {
            $errors[] = "Kondisi wajib dipilih.";
        }
        if (empty($post['tanggal_perolehan'])) {
            $errors[] = "Tanggal perolehan wajib diisi.";
        }
        if (empty($post['status_aset'])) {
            $errors[] = "Status aset wajib dipilih.";
        }

        if ($isCreate && $this->model->isIdExists($post['id'] ?? '')) {
            $errors[] = "NIM/ID sudah terdaftar, gunakan ID lain.";
        }

        return $errors;
    }

    /**
     * Validasi & proses upload file foto aset.
     * Mengembalikan nama file baru jika sukses, atau null jika tidak ada file diupload.
     * Melempar Exception berisi pesan error jika file tidak valid.
     */
    private function handleUpload(array $file, string $idForName): ?string
    {
        if (!isset($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null; // tidak ada file yang diupload, tidak masalah (opsional)
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Terjadi kesalahan saat mengunggah file.");
        }

        $allowedExt  = ['jpg', 'jpeg', 'png', 'pdf'];
        $maxSize     = 2 * 1024 * 1024; // 2MB
        $ext         = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedExt)) {
            throw new Exception("Format file tidak diizinkan. Gunakan JPG, PNG, atau PDF.");
        }
        if ($file['size'] > $maxSize) {
            throw new Exception("Ukuran file maksimal 2MB.");
        }

        $newFileName = 'foto_' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $idForName) . '_' . time() . '.' . $ext;
        $destination = $this->uploadDir . $newFileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new Exception("Gagal menyimpan file ke server.");
        }

        return $newFileName;
    }

    /** CREATE */
    public function store(array $post, array $files): void
    {
        $errors = $this->validate($post, true);

        $uploadedFile = null;
        if (empty($errors)) {
            try {
                $uploadedFile = $this->handleUpload($files['foto_aset'] ?? [], $post['id']);
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['old_input'] = $post;
            header("Location: ../views/tambah.php");
            exit;
        }

        $this->model->setId($post['id']);
        $this->model->setNamaBarang($post['nama_barang']);
        $this->model->setKodeAset($post['kode_aset']);
        $this->model->setKategoriAset($post['kategori_aset']);
        $this->model->setLokasi($post['lokasi']);
        $this->model->setJumlah((int)$post['jumlah']);
        $this->model->setKondisi($post['kondisi']);
        $this->model->setTanggalPerolehan($post['tanggal_perolehan']);
        $this->model->setStatusAset($post['status_aset']);
        $this->model->setFotoAset($uploadedFile);

        if ($this->model->create()) {
            header("Location: ../views/dashboard.php?msg=data_berhasil_ditambahkan");
        } else {
            $_SESSION['form_errors'] = ["Gagal menyimpan data ke database."];
            header("Location: ../views/tambah.php");
        }
        exit;
    }

    /** UPDATE */
    public function updateData(array $post, array $files): void
    {
        $errors = $this->validate($post, false);
        $id = $post['id'] ?? '';

        if (empty($id) || !$this->model->getById($id)) {
            $errors[] = "Data tidak ditemukan.";
        }

        $uploadedFile = null;
        $updateFile = false;
        if (empty($errors)) {
            try {
                $uploadedFile = $this->handleUpload($files['foto_aset'] ?? [], $id);
                if ($uploadedFile !== null) {
                    $updateFile = true;
                }
            } catch (Exception $e) {
                $errors[] = $e->getMessage();
            }
        }

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            header("Location: ../views/edit.php?id=" . urlencode($id));
            exit;
        }

        $this->model->setId($id);
        $this->model->setNamaBarang($post['nama_barang']);
        $this->model->setKodeAset($post['kode_aset']);
        $this->model->setKategoriAset($post['kategori_aset']);
        $this->model->setLokasi($post['lokasi']);
        $this->model->setJumlah((int)$post['jumlah']);
        $this->model->setKondisi($post['kondisi']);
        $this->model->setTanggalPerolehan($post['tanggal_perolehan']);
        $this->model->setStatusAset($post['status_aset']);
        if ($updateFile) {
            $this->model->setFotoAset($uploadedFile);
        }

        if ($this->model->update($updateFile)) {
            header("Location: ../views/dashboard.php?msg=data_berhasil_diperbarui");
        } else {
            $_SESSION['form_errors'] = ["Gagal memperbarui data."];
            header("Location: ../views/edit.php?id=" . urlencode($id));
        }
        exit;
    }

    /** DELETE */
    public function destroy(string $id): void
    {
        $this->model->delete($id);
        header("Location: ../views/dashboard.php?msg=data_berhasil_dihapus");
        exit;
    }
}
