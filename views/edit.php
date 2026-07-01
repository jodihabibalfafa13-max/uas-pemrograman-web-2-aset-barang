<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/../controllers/AsetController.php';

$id = $_GET['id'] ?? '';
$controller = new AsetController();
$row = $controller->getById($id);

if (!$row) {
    header("Location: dashboard.php");
    exit;
}

$errors = $_SESSION['form_errors'] ?? [];
unset($_SESSION['form_errors']);

$activePage = 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data - Manajemen Aset Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Edit Data Aset</h1>
                <p class="page-subtitle">Perbarui data aset: <?= htmlspecialchars($row['id']) ?></p>
            </div>
            <a href="dashboard.php" class="btn btn-outline btn-sm">&larr; Kembali</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <form action="../controllers/process_edit.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">
                <div class="form-grid">
                    <div class="form-group">
                        <label>ID / NIM</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($row['id']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label>Nama Barang *</label>
                        <input type="text" class="form-control" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kode Aset *</label>
                        <input type="text" class="form-control" name="kode_aset" value="<?= htmlspecialchars($row['kode_aset']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori Aset *</label>
                        <select class="form-control" name="kategori_aset" required>
                            <?php foreach (['Elektronik','Furnitur','Kendaraan','Peralatan Kantor','Lainnya'] as $k): ?>
                                <option value="<?= $k ?>" <?= ($row['kategori_aset'] === $k) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Lokasi *</label>
                        <input type="text" class="form-control" name="lokasi" value="<?= htmlspecialchars($row['lokasi']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah *</label>
                        <input type="number" min="1" class="form-control" name="jumlah" value="<?= (int)$row['jumlah'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kondisi *</label>
                        <select class="form-control" name="kondisi" required>
                            <?php foreach (['Baik','Rusak Ringan','Rusak Berat'] as $k): ?>
                                <option value="<?= $k ?>" <?= ($row['kondisi'] === $k) ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Perolehan *</label>
                        <input type="date" class="form-control" name="tanggal_perolehan" value="<?= htmlspecialchars($row['tanggal_perolehan']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status Aset *</label>
                        <select class="form-control" name="status_aset" required>
                            <?php foreach (['Aktif','Dalam Perbaikan','Tidak Aktif'] as $s): ?>
                                <option value="<?= $s ?>" <?= ($row['status_aset'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label>Foto Aset (kosongkan jika tidak ingin mengganti file)</label>
                        <input type="file" class="form-control" name="foto_aset" accept=".jpg,.jpeg,.png,.pdf">
                        <?php if (!empty($row['foto_aset'])): ?>
                            <small style="color:var(--muted);">File saat ini: <?= htmlspecialchars($row['foto_aset']) ?></small>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:auto; padding:10px 24px;">Perbarui Data</button>
            </form>
        </div>
    </main>
</div>
</body>
</html>
