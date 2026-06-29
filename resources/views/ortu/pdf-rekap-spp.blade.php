<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Pembayaran SPP</title>
    <style>
        * { margin: 0; padding: 0; }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: white;
        }

        /* ===== HEADER ===== */
        .header {
            background-color: #002171;
            color: white;
            padding: 20px 28px 16px;
            /* width: 100%; DIHAPUS AGAR TIDAK KEPOTONG */
        }
        .header-table { width: 100%; }
        .org-name {
            font-size: 15px;
            font-weight: bold;
            color: white;
        }
        .org-sub {
            font-size: 9px;
            color: #a0b4e8;
            margin-top: 2px;
        }
        .doc-label {
            font-size: 8px;
            color: #a0b4e8;
            text-transform: uppercase;
            margin-bottom: 3px;
            margin-top: 10px;
        }
        .doc-title {
            font-size: 18px;
            font-weight: bold;
            color: white;
        }
        .header-right-label {
            font-size: 8px;
            color: #a0b4e8;
            text-transform: uppercase;
            margin-bottom: 2px;
            text-align: right;
        }
        .header-right-val {
            font-size: 11px;
            font-weight: bold;
            color: white;
            text-align: right;
        }

        /* ===== INFO SANTRI ===== */
        .info-bar {
            background-color: #f8f9ff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 28px;
            /* width: 100%; DIHAPUS */
        }
        .info-table { width: 100%; }
        .info-label {
            font-size: 8px;
            color: #9ca3af;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .info-val {
            font-size: 12px;
            color: #111827;
            font-weight: bold;
        }
        .info-val-sm {
            font-size: 10px;
            color: #111827;
            font-weight: bold;
        }

        /* ===== STATISTIK ===== */
        .stat-table {
            width: 100%;
            border-bottom: 1px solid #e5e7eb;
            border-collapse: collapse;
        }
        .stat-table td {
            padding: 12px 18px;
            text-align: center;
            border-right: 1px solid #e5e7eb;
            width: 33.33%;
        }
        .stat-table td:last-child { border-right: none; }
        .stat-label {
            font-size: 8px;
            color: #9ca3af;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .stat-val { font-size: 17px; font-weight: bold; color: #111827; }
        .stat-val-green { font-size: 17px; font-weight: bold; color: #16a34a; }
        .stat-val-blue  { font-size: 17px; font-weight: bold; color: #002171; }
        .stat-sub { font-size: 8px; color: #6b7280; margin-top: 2px; }

        /* ===== TABEL RINCIAN ===== */
        .tabel-section { padding: 18px 28px 0; }
        .tabel-title {
            font-size: 8px;
            font-weight: bold;
            color: #6b7280;
            text-transform: uppercase;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 6px;
            margin-bottom: 10px;
        }

        table.rincian {
            width: 100%;
            border-collapse: collapse;
        }
        table.rincian thead tr {
            background-color: #002171;
        }
        table.rincian thead th {
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            color: white;
            text-transform: uppercase;
        }
        table.rincian thead th.center { text-align: center; }
        table.rincian tbody tr { border-bottom: 1px solid #f3f4f6; }
        table.rincian tbody tr:nth-child(even) { background-color: #fafafa; }
        table.rincian tbody td {
            padding: 10px 10px;
            font-size: 10px;
            color: #374151;
            vertical-align: middle;
        }
        table.rincian tbody td.center { text-align: center; }
        table.rincian tbody td.bold { font-weight: bold; color: #111827; }
        table.rincian tbody td.blue { color: #002171; font-weight: bold; }

        .badge-lunas {
            display: inline-block;
            background-color: #dcfce7;
            color: #15803d;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }
        .badge-belum {
            display: inline-block;
            background-color: #fee2e2;
            color: #dc2626;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }
        .badge-tunai {
            display: inline-block;
            background-color: #f3f4f6;
            color: #6b7280;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }
        .badge-online {
            display: inline-block;
            background-color: #eff6ff;
            color: #2563eb;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }

        /* ===== TOTAL ===== */
        .total-bar {
            background-color: #f0f4ff;
            border-top: 2px solid #002171;
            padding: 12px 28px;
            text-align: right;
            /* width: 100%; DIHAPUS */
        }
        .total-label {
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .total-amount {
            font-size: 16px;
            font-weight: bold;
            color: #002171;
        }

        /* ===== FOOTER ===== */
        .footer {
            padding: 16px 28px 20px;
            border-top: 1px solid #f3f4f6;
            /* width: 100%; DIHAPUS */
        }
        .footer-table { width: 100%; }
        .footer-note {
            font-size: 8px;
            color: #9ca3af;
            line-height: 1.7;
        }
        .ttd-box {
            width: 110px;
            height: 55px;
            border-bottom: 1px solid #d1d5db;
            margin: 0 auto 4px;
        }
        .ttd-label {
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="vertical-align:top; width: 65%;">
                    <div class="org-name">TPQ NURUL IMAN</div>
                    <div class="org-sub">Taman Pendidikan Al-Qur'an</div>
                    <div class="doc-label">Dokumen Resmi</div>
                    <div class="doc-title">Rekap Pembayaran SPP</div>
                </td>
                <td align="right" style="vertical-align:top; width: 35%;">
                    <div class="header-right-label">Dicetak Pada</div>
                    <div class="header-right-val">{{ $tanggalCetak }}</div>
                    <div class="header-right-label" style="margin-top:10px;">Tahun Ajaran</div>
                    <div class="header-right-val">{{ now()->format('Y') }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- INFO SANTRI --}}
    <div class="info-bar">
        <table class="info-table">
            <tr>
                <td style="width:35%;">
                    <div class="info-label">Nama Santri & Wali</div>
                    <div class="info-val">{{ $student->nama }}</div>
                    <div style="font-size:9px; color:#4b5563; margin-top:3px;">Wali: {{ Auth::user()->name }}</div>
                </td>
                <td style="width:20%; vertical-align:top;">
                    <div class="info-label">NIS</div>
                    <div class="info-val-sm">{{ $student->nis }}</div>
                </td>
                <td style="width:25%; vertical-align:top;">
                    <div class="info-label">Guru TPQ</div>
                    <div class="info-val-sm">{{ $student->guru_tpq ?? '—' }}</div>
                </td>
                <td style="width:20%; vertical-align:top;">
                    <div class="info-label">SPP / Bulan</div>
                    <div class="info-val-sm">Rp 30.000</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- STATISTIK --}}
    <table class="stat-table">
        <tr>
            <td>
                <div class="stat-label">Total Terbayar</div>
                <div class="stat-val-green">{{ $totalBayar }} Bulan</div>
                <div class="stat-sub">Sudah Lunas</div>
            </td>
            <td>
                <div class="stat-label">Total Nominal</div>
                <div class="stat-val-blue">Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
                <div class="stat-sub">Total yang telah dibayar</div>
            </td>
            <td>
                <div class="stat-label">Total Data</div>
                <div class="stat-val">{{ $riwayat->count() }} Entri</div>
                <div class="stat-sub">Semua record SPP</div>
            </td>
        </tr>
    </table>

    {{-- TABEL RINCIAN --}}
    <div class="tabel-section">
        <div class="tabel-title">Rincian Pembayaran</div>
        <table class="rincian">
            <thead>
                <tr>
                    <th style="width:5%;">No</th>
                    <th style="width:20%;">Periode SPP</th>
                    <th style="width:15%;">Nominal</th>
                    <th style="width:23%;">Metode</th>
                    <th style="width:17%;" class="center">Status</th>
                    <th style="width:20%;">Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $index => $item)
                    <tr>
                        <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="bold">{{ $namaBulanArr[$item->bulan] ?? $item->bulan }} {{ $item->tahun }}</td>
                        <td class="blue">Rp 30.000</td>
                        <td>
                            @if($item->status == 'Sudah Lunas')
                                @if(empty($item->metode) || $item->metode === 'Offline')
                                    <span class="badge-tunai">Tunai / Admin</span>
                                @else
                                    <span class="badge-online">{{ $item->metode }}</span>
                                @endif
                            @else
                                <span style="color:#d1d5db;">—</span>
                            @endif
                        </td>
                        <td class="center">
                            @if($item->status == 'Sudah Lunas')
                                <span class="badge-lunas">LUNAS</span>
                            @else
                                <span class="badge-belum">BELUM</span>
                            @endif
                        </td>
                        <td>
                            @if($item->status == 'Sudah Lunas' && $item->updated_at)
                                {{ $item->updated_at->format('d/m/Y') }}
                            @else
                                <span style="color:#d1d5db;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:#9ca3af; padding:16px; font-style:italic;">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- TOTAL --}}
    <div class="total-bar">
        <div class="total-label">Total Pembayaran Lunas</div>
        <div class="total-amount">Rp {{ number_format($totalNominal, 0, ',', '.') }}</div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <table class="footer-table">
            <tr>
                <td style="vertical-align:bottom;">
                    <div class="footer-note">
                        Dokumen ini diterbitkan secara otomatis oleh sistem TPQ Nurul Iman.<br>
                        Sah sebagai bukti rekap pembayaran SPP yang telah dilakukan.<br>
                        Jika terdapat ketidaksesuaian, hubungi admin TPQ.
                    </div>
                </td>
                <td style="text-align:center; vertical-align:bottom; width:150px;">
                    <div class="ttd-box"></div>
                    <div class="ttd-label">Bendahara / Admin TPQ</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>