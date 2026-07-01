<?php
// $activePage harus di-set oleh halaman pemanggil sebelum include file ini
$activePage = $activePage ?? '';
?>
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">&#128230;</div>
        <div class="sidebar-brand-text">Manajemen<br>Aset Barang</div>
    </div>
    <div class="sidebar-welcome">Welcome, <?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?></div>

    <ul class="nav-menu">
        <li><a href="dashboard.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">&#128202; Dashboard</a></li>
        <li><a href="tambah.php" class="<?= $activePage === 'tambah' ? 'active' : '' ?>">&#10133; Tambah Aset</a></li>
        <li><a href="laporan.php" class="<?= $activePage === 'laporan' ? 'active' : '' ?>">&#128196; Laporan</a></li>
        <li><a href="../logout.php" onclick="return confirm('Yakin ingin logout?');">&#8630; Logout</a></li>
    </ul>
</aside>
