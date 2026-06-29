<?php

namespace App\Exports;

use App\Models\Finance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class FinanceExport implements FromCollection, WithHeadings, WithMapping
{
    protected $bulan;
    protected $tahun;

    public function __construct($bulan, $tahun)
    {
        $this->bulan = str_pad($bulan, 2, '0', STR_PAD_LEFT);
        $this->tahun = $tahun;
    }

    public function collection()
    {
        return Finance::whereMonth('tanggal', $this->bulan)
                      ->whereYear('tanggal', $this->tahun)
                      ->orderBy('tanggal', 'asc')
                      ->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Jenis',
            'Kategori',
            'Keterangan / Deskripsi',
            'Nominal (Rp)'
        ];
    }

    public function map($finance): array
    {
        return [
            Carbon::parse($finance->tanggal)->format('d-m-Y'),
            $finance->jenis,
            $finance->kategori,
            $finance->deskripsi,
            $finance->nominal
        ];
    }
}