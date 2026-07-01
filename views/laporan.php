<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/../models/Aset.php';

$model = new Aset();
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$data = $model->getLaporan($status, $kategori);

$activePage = 'laporan';

function badgeClassL(string $status): string
{
    return match ($status) {
        'Aktif'           => 'badge-success',
        'Dalam Perbaikan' => 'badge-warning',
        'Tidak Aktif'     => 'badge-danger',
        default           => 'badge-warning',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data - Manajemen Aset Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Laporan Data Aset Barang</h1>
                <p class="page-subtitle">Export laporan dalam format PDF atau Excel</p>
            </div>
            <div style="display:flex; gap:8px;">
                <a class="btn btn-danger btn-sm" href="../controllers/export_pdf.php?status=<?= urlencode($status) ?>&kategori=<?= urlencode($kategori) ?>">&#128196; Export PDF</a>
                <a class="btn btn-secondary btn-sm" href="../controllers/export_excel.php?status=<?= urlencode($status) ?>&kategori=<?= urlencode($kategori) ?>">&#128202; Export Excel</a>
            </div>
        </div>

        <div class="card">
            <form class="filter-bar" method="GET" action="laporan.php">
                <select name="status">
                    <option value="">Semua Status</option>
                    <?php foreach (['Aktif','Dalam Perbaikan','Tidak Aktif'] as $s): ?>
                        <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php foreach (['Elektronik','Furnitur','Kendaraan','Peralatan Kantor','Lainnya'] as $k): ?>
                        <option value="<?= $k ?>" <?= $kategori === $k ? 'selected' : '' ?>><?= $k ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline btn-sm">&#128269; Filter</button>
            </form>

            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>ID/NIM</th><th>Nama Barang</th><th>Kode Aset</th>
                        <th>Kategori</th><th>Lokasi</th><th>Jumlah</th><th>Kondisi</th><th>Tgl Perolehan</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="10" style="text-align:center; color:var(--muted); padding:24px;">Tidak ada data untuk filter ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($data as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                            <td><?= htmlspecialchars($row['kode_aset']) ?></td>
                            <td><?= htmlspecialchars($row['kategori_aset']) ?></td>
                            <td><?= htmlspecialchars($row['lokasi']) ?></td>
                            <td><?= (int)$row['jumlah'] ?></td>
                            <td><?= htmlspecialchars($row['kondisi']) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($row['tanggal_perolehan']))) ?></td>
                            <td><span class="badge <?= badgeClassL($row['status_aset']) ?>"><?= htmlspecialchars($row['status_aset']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>
    </main>
</div>
</body>
</html>
