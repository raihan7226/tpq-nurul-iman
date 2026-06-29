<?php

namespace App\Exports;

use App\Models\Finance;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;

class PengeluaranExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $bulan;
    protected $tahun;
    protected $kategori;
    protected $namaBulan;

    public function __construct($bulan, $tahun, $kategori)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
        $this->kategori = $kategori ?: 'Semua Kategori';

        $namaBulanArr = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $this->namaBulan = $namaBulanArr[$bulan];
    }

    public function headings(): array
    {
        return [
            ['TPQ NURUL IMAN'],
            ['Laporan Rincian Pengeluaran'],
            ['Periode: ' . $this->namaBulan . ' ' . $this->tahun . ' | Kategori: ' . $this->kategori],
            [''], 
            ['No', 'Tanggal', 'Kategori', 'Deskripsi Pengeluaran', 'Nominal (Rp)'] 
        ];
    }

    public function array(): array
    {
        $query = Finance::where('jenis', 'Pengeluaran')
                        ->whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun)
                        ->orderBy('tanggal', 'asc');

        if ($this->kategori && $this->kategori != 'Semua Kategori') {
            $query->where('kategori', $this->kategori);
        }

        $pengeluaran = $query->get();
        
        $data = [];
        $total = 0;
        $no = 1;

        foreach ($pengeluaran as $item) {
            $data[] = [
                $no++,
                Carbon::parse($item->tanggal)->format('d-m-Y'),
                $item->kategori,
                $item->deskripsi,
                '- Rp ' . number_format($item->nominal, 0, ',', '.') // Format persis seperti PDF
            ];
            $total += $item->nominal;
        }

        $data[] = [
            '', 
            '', 
            '', 
            'TOTAL PENGELUARAN', 
            'Rp ' . number_format($total, 0, ',', '.')
        ];

        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $query = Finance::where('jenis', 'Pengeluaran')
                        ->whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun);
        if ($this->kategori && $this->kategori != 'Semua Kategori') {
            $query->where('kategori', $this->kategori);
        }
        $dataCount = $query->count();
        $totalRowIndex = 5 + $dataCount + 1;

        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');

        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            3 => ['font' => ['italic' => true], 'alignment' => ['horizontal' => 'center']],
            5 => ['font' => ['bold' => true], 'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN]]],
            $totalRowIndex => ['font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']]] // Warna merah gelap untuk total pengeluaran
        ];
    }
}