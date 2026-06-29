<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengeluaran TPQ</title>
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
        .pengeluaran { color: #dc2626; font-weight: bold; }
        .total-row th, .total-row td { background-color: #f8f9fa; font-size: 14px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>TPQ NURUL IMAN</h1>
        <p>Laporan Rincian Pengeluaran</p>
        <p>Periode: {{ $namaBulan }} {{ $tahun }} | Kategori: {{ $kategori ?? 'Semua Kategori' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Kategori</th>
                <th style="width: 40%;">Deskripsi / Vendor</th>
                <th style="width: 20%;" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengeluaran as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td class="text-right pengeluaran">- {{ number_format($item->nominal, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada catatan pengeluaran pada periode ini.</td>
                </tr>
            @endforelse
            <tr class="total-row">
                <th colspan="4" class="text-right">Total Pengeluaran:</th>
                <td class="text-right pengeluaran">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

</body>
</html>