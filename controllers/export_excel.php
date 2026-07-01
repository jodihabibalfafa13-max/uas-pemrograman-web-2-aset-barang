<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/../models/Aset.php';

/**
 * Export laporan ke format Excel (.xls).
 * Menggunakan pendekatan HTML table yang di-render sebagai file Excel
 * (tanpa dependency composer/library eksternal), lazim dipakai untuk
 * export sederhana dari PHP native.
 */
$model = new Aset();
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$data = $model->getLaporan($status, $kategori);

$filename = 'Laporan_Aset_Barang_' . date('Ymd_His') . '.xls';

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Cache-Control: max-age=0");

echo "\xEF\xBB\xBF"; // BOM agar karakter UTF-8 tampil benar di Excel
?>
<table border="1">
    <thead>
        <tr style="background-color:#6c5ce7; color:#ffffff; font-weight:bold;">
            <th>No</th>
            <th>ID / NIM</th>
            <th>Nama Barang</th>
            <th>Kode Aset</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Tanggal Perolehan</th>
            <th>Status Aset</th>
            <th>Tanggal Input</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data)): ?>
            <tr><td colspan="11" style="text-align:center;">Tidak ada data.</td></tr>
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
                <td><?= htmlspecialchars($row['status_aset']) ?></td>
                <td><?= htmlspecialchars(date('d-m-Y H:i', strtotime($row['tanggal_input']))) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
