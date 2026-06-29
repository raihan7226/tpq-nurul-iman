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

class LaporanKasExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $bulan;
    protected $tahun;
    protected $namaBulan;

    // Laporan Kas biasanya hanya difilter berdasarkan bulan dan tahun
    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;

        $namaBulanArr = [
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
            '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
            '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        $this->namaBulan = $namaBulanArr[$bulan];
    }

    // Mengatur Header Laporan
    public function headings(): array
    {
        return [
            ['TPQ NURUL IMAN'],
            ['Laporan Arus Kas (Pemasukan & Pengeluaran)'],
            ['Periode: ' . $this->namaBulan . ' ' . $this->tahun],
            [''], // Baris kosong untuk spasi
            ['No', 'Tanggal', 'Jenis Transaksi', 'Kategori', 'Keterangan', 'Pemasukan (Rp)', 'Pengeluaran (Rp)'] 
        ];
    }

    // Mengisi data transaksi dan kalkulasi Saldo
    public function array(): array
    {
        // Ambil semua data keuangan (Pemasukan & Pengeluaran) di bulan dan tahun yang dipilih
        $finances = Finance::whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun)
                        ->orderBy('tanggal', 'asc') // Urutkan dari tanggal paling awal
                        ->orderBy('id', 'asc')
                        ->get();
        
        $data = [];
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        $no = 1;

        foreach ($finances as $item) {
            // Pisahkan nominal berdasarkan jenisnya
            $pemasukan = $item->jenis == 'Pemasukan' ? $item->nominal : 0;
            $pengeluaran = $item->jenis == 'Pengeluaran' ? $item->nominal : 0;

            $totalPemasukan += $pemasukan;
            $totalPengeluaran += $pengeluaran;

            $data[] = [
                $no++,
                Carbon::parse($item->tanggal)->format('d-m-Y'),
                $item->jenis,
                $item->kategori,
                $item->deskripsi,
                $pemasukan > 0 ? '+ ' . number_format($pemasukan, 0, ',', '.') : '-', // Jika kosong tampil strip
                $pengeluaran > 0 ? '- ' . number_format($pengeluaran, 0, ',', '.') : '-', // Jika kosong tampil strip
            ];
        }

        // Hitung Saldo Bersih
        $saldo = $totalPemasukan - $totalPengeluaran;

        // Tambahkan baris pembatas kosong
        $data[] = ['', '', '', '', '', '', ''];

        // Tambahkan blok Total di bagian bawah
        $data[] = [
            '', '', '', '', 
            'TOTAL PEMASUKAN', 
            '+ Rp ' . number_format($totalPemasukan, 0, ',', '.'), 
            ''
        ];
        
        $data[] = [
            '', '', '', '', 
            'TOTAL PENGELUARAN', 
            '', 
            '- Rp ' . number_format($totalPengeluaran, 0, ',', '.')
        ];

        $data[] = [
            '', '', '', '', 
            'SALDO KAS BERSIH', 
            'Rp ' . number_format($saldo, 0, ',', '.'), 
            ''
        ];

        return $data;
    }

    // Memberikan style tebal, merge judul, dan warna pada Excel
    public function styles(Worksheet $sheet)
    {
        $financesCount = Finance::whereMonth('tanggal', $this->bulan)
                        ->whereYear('tanggal', $this->tahun)->count();
        
        // Kalkulasi posisi baris untuk styling
        $barisTotalPemasukan = 5 + $financesCount + 2; // +1 spasi, +1 baris ini
        $barisTotalPengeluaran = $barisTotalPemasukan + 1;
        $barisSaldo = $barisTotalPengeluaran + 1;

        // Menggabungkan (Merge) Cell dari Kolom A sampai G agar judul berada di tengah
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A2:G2');
        $sheet->mergeCells('A3:G3');

        return [
            1 => ['font' => ['bold' => true, 'size' => 14], 'alignment' => ['horizontal' => 'center']],
            2 => ['font' => ['bold' => true, 'size' => 12], 'alignment' => ['horizontal' => 'center']],
            3 => ['font' => ['italic' => true], 'alignment' => ['horizontal' => 'center']],
            5 => ['font' => ['bold' => true], 'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN]]],
            
            // Pewarnaan baris akhir
            $barisTotalPemasukan => ['font' => ['bold' => true, 'color' => ['rgb' => '002171']]], // Biru
            $barisTotalPengeluaran => ['font' => ['bold' => true, 'color' => ['rgb' => 'B91C1C']]], // Merah
            $barisSaldo => ['font' => ['bold' => true, 'size' => 11]] // Hitam tebal
        ];
    }
}