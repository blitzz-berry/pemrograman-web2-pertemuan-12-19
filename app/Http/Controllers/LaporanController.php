<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function transaksi(string $kategori): array
    {
        $rows = [
            ['kode' => 'TRX-001', 'tanggal' => '2026-11-01', 'keterangan' => 'Iuran Kas Anggota Bulan November', 'kategori' => 'Pemasukan', 'nominal' => 1500000],
            ['kode' => 'TRX-002', 'tanggal' => '2026-11-05', 'keterangan' => 'Pembelian Spanduk & ATK Workshop Laravel', 'kategori' => 'Pengeluaran', 'nominal' => 450000],
            ['kode' => 'TRX-003', 'tanggal' => '2026-11-10', 'keterangan' => 'Dana Sponsorship Seminar Nasional IT', 'kategori' => 'Pemasukan', 'nominal' => 3000000],
            ['kode' => 'TRX-004', 'tanggal' => '2026-11-14', 'keterangan' => 'Konsumsi Pemateri dan Panitia Workshop', 'kategori' => 'Pengeluaran', 'nominal' => 850000],
            ['kode' => 'TRX-005', 'tanggal' => '2026-11-18', 'keterangan' => 'Sewa Peralatan Sound System & Dokumentasi', 'kategori' => 'Pengeluaran', 'nominal' => 600000],
        ];

        return $kategori === 'Semua' ? $rows : array_values(array_filter($rows, fn ($row) => $row['kategori'] === $kategori));
    }

    private function data(string $kategori): array
    {
        $rows = $this->transaksi($kategori);
        $masuk = array_sum(array_column(array_filter($rows, fn ($r) => $r['kategori'] === 'Pemasukan'), 'nominal'));
        $keluar = array_sum(array_column(array_filter($rows, fn ($r) => $r['kategori'] === 'Pengeluaran'), 'nominal'));

        return ['transaksi' => $rows, 'kategori_aktif' => $kategori, 'rekap' => ['total_masuk' => $masuk, 'total_keluar' => $keluar, 'saldo_akhir' => $masuk - $keluar]];
    }

    private function kategori(Request $request): string
    {
        $kategori = $request->query('kategori', 'Semua');
        abort_unless(in_array($kategori, ['Semua', 'Pemasukan', 'Pengeluaran'], true), 404);
        return $kategori;
    }

    public function index(Request $request)
    {
        return view('laporan_index', $this->data($this->kategori($request)));
    }

    public function exportPdf(Request $request)
    {
        $kategori = $this->kategori($request);
        $data = $this->data($kategori) + ['tanggal_cetak' => now()->format('d-m-Y')];
        $pdf = Pdf::loadView('laporan_pdf', $data)->setPaper('a4', 'portrait');
        $filename = 'laporan-kas-' . strtolower($kategori) . '-' . now()->format('Ymd') . '.pdf';

        return $request->query('mode') === 'stream' ? $pdf->stream($filename) : $pdf->download($filename);
    }

    public function exportCsv(Request $request)
    {
        $data = $this->data($this->kategori($request));
        $filename = 'laporan-kas-' . strtolower($data['kategori_aktif']) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['No', 'Kode Transaksi', 'Tanggal', 'Keterangan', 'Kategori', 'Nominal (Rp)'], ';');
            foreach ($data['transaksi'] as $i => $row) {
                fputcsv($file, [$i + 1, $row['kode'], $row['tanggal'], $row['keterangan'], $row['kategori'], $row['nominal']], ';');
            }
            fputcsv($file, []);
            fputcsv($file, ['', '', '', 'TOTAL PEMASUKAN', '', $data['rekap']['total_masuk']], ';');
            fputcsv($file, ['', '', '', 'TOTAL PENGELUARAN', '', $data['rekap']['total_keluar']], ';');
            fputcsv($file, ['', '', '', 'SALDO AKHIR', '', $data['rekap']['saldo_akhir']], ';');
            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
