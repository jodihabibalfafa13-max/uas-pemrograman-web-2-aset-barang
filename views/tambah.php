<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();

$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['old_input']);

$activePage = 'tambah';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data - Manajemen Aset Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Tambah Data Aset</h1>
                <p class="page-subtitle">Lengkapi form di bawah ini untuk mendaftarkan aset baru</p>
            </div>
            <a href="dashboard.php" class="btn btn-outline btn-sm">&larr; Kembali</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <form action="../controllers/process_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ID / NIM *</label>
                        <input type="text" class="form-control" name="id" value="<?= htmlspecialchars($old['id'] ?? '') ?>" placeholder="Contoh: 251011700378" required>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" class="form-control" name="nama_barang" value="<?= htmlspecialchars($old['nama_barang'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kode Aset *</label>
                        <input type="text" class="form-control" name="kode_aset" value="<?= htmlspecialchars($old['kode_aset'] ?? '') ?>" placeholder="Contoh: AST-0006" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Aset *</label>
                        <select class="form-control" name="kategori_aset" required>
                            <?php foreach (['Elektronik','Furnitur','Kendaraan','Peralatan Kantor','Lainnya'] as $k): ?>
                                <option value="<?= $k ?>" <?= (($old['kategori_aset'] ?? '') === $k) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lokasi *</label>
                        <input type="text" class="form-control" name="lokasi" value="<?= htmlspecialchars($old['lokasi'] ?? '') ?>" placeholder="Contoh: Ruang IT" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" min="1" class="form-control" name="jumlah" value="<?= htmlspecialchars($old['jumlah'] ?? '1') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kondisi *</label>
                        <select class="form-control" name="kondisi" required>
                            <?php foreach (['Baik','Rusak Ringan','Rusak Berat'] as $k): ?>
                                <option value="<?= $k ?>" <?= (($old['kondisi'] ?? 'Baik') === $k) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Perolehan *</label>
                        <input type="date" class="form-control" name="tanggal_perolehan" value="<?= htmlspecialchars($old['tanggal_perolehan'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status Aset *</label>
                        <select class="form-control" name="status_aset" required>
                            <?php foreach (['Aktif','Dalam Perbaikan','Tidak Aktif'] as $s): ?>
                                <option value="<?= $s ?>" <?= (($old['status_aset'] ?? 'Aktif') === $s) ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Foto Aset (opsional, JPG/PNG/PDF, maks 2MB)</label>
                        <input type="file" class="form-control" name="foto_aset" accept=".jpg,.jpeg,.png,.pdf">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:auto; padding:10px 24px;">Simpan Data</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
