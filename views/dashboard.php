<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/../controllers/AsetController.php';

$controller = new AsetController();
$keyword = trim($_GET['q'] ?? '');
$data = $controller->getAll($keyword);
$stat = $controller->getStatistik();

$msg = $_GET['msg'] ?? '';
$msgMap = [
    'data_berhasil_ditambahkan' => 'Data aset berhasil ditambahkan.',
    'data_berhasil_diperbarui'  => 'Data aset berhasil diperbarui.',
    'data_berhasil_dihapus'     => 'Data aset berhasil dihapus.',
];

$activePage = 'dashboard';

function badgeClass(string $status): string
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
    <title>Dashboard - Manajemen Aset Barang</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/partials/sidebar.php'; ?>

    <main class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Selamat datang di sistem manajemen aset barang</p>
            </div>
        </div>

        <?php if ($msg && isset($msgMap[$msg])): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msgMap[$msg]) ?></div>
        <?php endif; ?>

        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-icon" style="background:#6c5ce7;">&#128230;</div>
                <div><p class="stat-value"><?= (int)$stat['total'] ?></p><p class="stat-label">Total Aset</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#00b894;">&#9989;</div>
                <div><p class="stat-value"><?= (int)$stat['aktif'] ?></p><p class="stat-label">Aktif</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fdcb6e;">&#128295;</div>
                <div><p class="stat-value"><?= (int)$stat['perbaikan'] ?></p><p class="stat-label">Dalam Perbaikan</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#e17055;">&#10060;</div>
                <div><p class="stat-value"><?= (int)$stat['tidak_aktif'] ?></p><p class="stat-label">Tidak Aktif</p></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 style="margin:0;">Data Aset Barang <span style="color:var(--muted); font-weight:400; font-size:13px;">(<?= count($data) ?> records)</span></h3>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <form class="search-box" method="GET" action="dashboard.php">
                        <input type="text" name="q" placeholder="Cari data..." value="<?= htmlspecialchars($keyword) ?>">
                        <button type="submit" class="btn btn-outline btn-sm">&#128269; Cari</button>
                    </form>
                    <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah</a>
                </div>
            </div>

            <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID / NIM</th>
                        <th>Nama Barang</th>
                        <th>Kode Aset</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                        <tr><td colspan="10" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data.</td></tr>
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
                            <td><span class="badge <?= badgeClass($row['status_aset']) ?>"><?= htmlspecialchars($row['status_aset']) ?></span></td>
                            <td>
                                <div class="action-icons">
                                    <a class="icon-btn icon-edit" href="edit.php?id=<?= urlencode($row['id']) ?>" title="Edit">&#9998;</a>
                                    <a class="icon-btn icon-delete" href="../controllers/process_delete.php?id=<?= urlencode($row['id']) ?>"
                                       onclick="return confirm('Yakin ingin menghapus data ini?');" title="Hapus">&#128465;</a>
                                </div>
                            </td>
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
