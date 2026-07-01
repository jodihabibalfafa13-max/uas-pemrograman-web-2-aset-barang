<?php
require_once __DIR__ . '/../includes/session_check.php';
requireLogin();
require_once __DIR__ . '/../models/Aset.php';
require_once __DIR__ . '/../libs/fpdf/fpdf.php';

/**
 * Class LaporanPDF
 * Extends FPDF untuk membuat laporan Data Aset Barang dalam format PDF.
 * Menerapkan konsep OOP: Inheritance (mewarisi class FPDF) dan
 * Polymorphism (override method Header() & Footer() bawaan FPDF).
 */
class LaporanPDF extends FPDF
{
    // Override method Header() milik FPDF (Polymorphism)
    public function Header(): void
    {
        $this->SetFont('Arial', 'B', 13);
        $this->Cell(0, 8, 'Laporan Data Aset Barang', 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 6, 'Universitas Pamulang - Sistem Informasi', 0, 1, 'C');
        $this->Ln(4);
    }

    // Override method Footer() milik FPDF (Polymorphism)
    public function Footer(): void
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . ' - Dicetak: ' . date('d-m-Y H:i'), 0, 0, 'C');
    }

    public function TabelData(array $data): void
    {
        $this->SetFont('Arial', 'B', 8);
        $this->SetFillColor(108, 92, 231);
        $this->SetTextColor(255, 255, 255);

        $widths = [8, 20, 34, 22, 26, 22, 14, 20, 24, 20];
        $headers = ['No', 'ID/NIM', 'Nama Barang', 'Kode', 'Kategori', 'Lokasi', 'Jml', 'Kondisi', 'Tgl Perolehan', 'Status'];

        foreach ($headers as $i => $h) {
            $this->Cell($widths[$i], 8, $h, 1, 0, 'C', true);
        }
        $this->Ln();

        $this->SetFont('Arial', '', 7.5);
        $this->SetTextColor(0, 0, 0);
        $fill = false;

        if (empty($data)) {
            $this->Cell(array_sum($widths), 8, 'Tidak ada data.', 1, 1, 'C');
            return;
        }

        foreach ($data as $i => $row) {
            $this->SetFillColor(244, 245, 251);
            $this->Cell($widths[0], 7, (string)($i + 1), 1, 0, 'C', $fill);
            $this->Cell($widths[1], 7, $row['id'], 1, 0, 'L', $fill);
            $this->Cell($widths[2], 7, $row['nama_barang'], 1, 0, 'L', $fill);
            $this->Cell($widths[3], 7, $row['kode_aset'], 1, 0, 'L', $fill);
            $this->Cell($widths[4], 7, $row['kategori_aset'], 1, 0, 'L', $fill);
            $this->Cell($widths[5], 7, $row['lokasi'], 1, 0, 'L', $fill);
            $this->Cell($widths[6], 7, (string)$row['jumlah'], 1, 0, 'C', $fill);
            $this->Cell($widths[7], 7, $row['kondisi'], 1, 0, 'C', $fill);
            $this->Cell($widths[8], 7, date('d-m-Y', strtotime($row['tanggal_perolehan'])), 1, 0, 'C', $fill);
            $this->Cell($widths[9], 7, $row['status_aset'], 1, 0, 'C', $fill);
            $this->Ln();
            $fill = !$fill;
        }
    }
}

$model = new Aset();
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$data = $model->getLaporan($status, $kategori);

$pdf = new LaporanPDF('L', 'mm', 'A4'); // Landscape agar tabel muat
$pdf->AddPage();
$pdf->TabelData($data);
$pdf->Output('D', 'Laporan_Aset_Barang_' . date('Ymd_His') . '.pdf');
