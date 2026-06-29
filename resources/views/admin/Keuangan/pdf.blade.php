<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan TPQ</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #002171; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #002171; font-size: 24px; }
        .header p { margin: 5px 0 0 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #002171; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary { margin-top: 20px; width: 50%; float: right; }
        .summary th { background-color: #f8f9fa; color: #333; }
        .pemasukan { color: #16a34a; font-weight: bold; }
        .pengeluaran { color: #dc2626; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>TPQ NURUL IMAN</h1>
        <p>Laporan Keuangan Periode: {{ $namaBulan }} {{ $tahun }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 40%;">Deskripsi</th>
                <th style="width: 20%;" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>
                        {{ $item->kategori }}<br>
                        <small style="color: gray;">{{ $item->jenis }}</small>
                    </td>
                    <td>{{ $item->deskripsi }}</td>
                    <td class="text-right">
                        @if($item->jenis == 'Pemasukan')
                            <span class="pemasukan">+ {{ number_format($item->nominal, 0, ',', '.') }}</span>
                        @else
                            <span class="pengeluaran">- {{ number_format($item->nominal, 0, ',', '.') }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada transaksi pada bulan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <th>Total Pemasukan</th>
            <td class="text-right pemasukan">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Pengeluaran</th>
            <td class="text-right pengeluaran">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Surplus / Defisit Bulan Ini</th>
            <td class="text-right" style="font-weight: bold; font-size: 14px;">
                Rp {{ number_format($totalPemasukan - $totalPengeluaran, 0, ',', '.') }}
            </td>
        </tr>
    </table>

</body>
</html>