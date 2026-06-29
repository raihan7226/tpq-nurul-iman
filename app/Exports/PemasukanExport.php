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

class PemasukanExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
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

    // Mengatur Header (Judul dan Periode di atas tabel)
    public function headings(): array
    {
        return [
            ['TPQ NURUL IMAN'],
            ['Laporan Rincian Pemasukan'],
            ['Periode: ' . $this->namaBulan . ' ' . $this->tahun . ' | Kategori: ' . $this->kategori],
            [''], // Baris kosong sebagai spasi
            ['No', 'Tanggal', 'Kategori', 'Deskripsi Sumber', 'Nominal (Rp)'] // Judul Kolom Tabel
        ];
    }

    // Mengisi data array termasuk total di baris paling bawah
    public function array(): array
    {
        $query = Finance::where('jenis', 'Pemasukan')
                        ->whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun)
                        ->orderBy('tanggal', 'asc');

        if ($this->kategori && $this->kategori != 'Semua Kategori') {
            $query->where('kategori', $this->kategori);
        }

        $pemasukan = $query->get();
        
        $data = [];
        $total = 0;
        $no = 1;

        // Loop data transaksi
        foreach ($pemasukan as $item) {
            $data[] = [
                $no++,
                Carbon::parse($item->tanggal)->format('d-m-Y'),
                $item->kategori,
                $item->deskripsi,
                '+ Rp ' . number_format($item->nominal, 0, ',', '.') // Format persis seperti PDF
            ];
            $total += $item->nominal;
        }

        // Tambahkan baris Total di paling bawah
        $data[] = [
            '', 
            '', 
            '', 
            'TOTAL PEMASUKAN', 
            'Rp ' . number_format($total, 0, ',', '.')
        ];

        return $data;
    }

    // Memberikan style tebal (bold), merge judul, dan garis pada Excel
    public function styles(Worksheet $sheet)
    {
        // Hitung baris posisi total (5 baris headings + jumlah data + 1 baris total)
        $query = Finance::where('jenis', 'Pemasukan')
                        ->whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun);
        if ($this->kategori && $this->kategori != 'Semua Kategori') {
            $query->where('kategori', $this->kategori);
        }
        $dataCount = $query->count();
        $totalRowIndex = 5 + $dataCount + 1;

        // Menggabungkan (Merge) Cell untuk Judul Laporan agar di tengah
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');

        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            3 => ['font' => ['italic' => true], 'alignment' => ['horizontal' => 'center']],
            5 => ['font' => ['bold' => true], 'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN]]],
            $totalRowIndex => ['font' => ['bold' => true, 'color' => ['rgb' => '002171']]] // Warna biru gelap untuk total
        ];
    }
}