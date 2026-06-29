<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran SPP</title>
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
            padding: 20px 24px 16px;
            /* width: 100%; DIHAPUS AGAR TIDAK KEPOTONG */
        }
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
        }
        .doc-title {
            font-size: 18px;
            font-weight: bold;
            color: white;
        }
        .badge-lunas {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 5px 12px;
            border-radius: 15px;
            text-align: center;
        }

        /* ===== BODY ===== */
        .body {
            padding: 18px 24px;
        }

        /* No Bukti Bar */
        .no-bukti-bar {
            background-color: #f0f4ff;
            border: 1px dashed #93c5fd;
            border-radius: 6px;
            padding: 8px 14px;
            margin-bottom: 18px;
            /* width: 100%; DIHAPUS */
        }
        .no-bukti-bar table { width: 100%; }
        .no-bukti-label {
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
            text-transform: uppercase;
        }
        .no-bukti-val {
            font-size: 12px;
            color: #002171;
            font-weight: bold;
        }
        .tgl-cetak {
            font-size: 9px;
            color: #9ca3af;
            text-align: right;
        }

        /* Section label */
        .section-label {
            font-size: 8px;
            font-weight: bold;
            color: #9ca3af;
            text-transform: uppercase;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        /* Detail table */
        .detail-table {
            width: 100%;
            margin-bottom: 16px;
            border-collapse: collapse;
        }
        .detail-table td {
            padding: 0 0 10px 0;
            vertical-align: top;
            width: 50%;
        }
        .detail-label {
            font-size: 8px;
            color: #9ca3af;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .detail-value {
            font-size: 12px;
            color: #111827;
            font-weight: bold;
        }
        .detail-value-sm {
            font-size: 11px;
            color: #111827;
            font-weight: bold;
        }

        /* Nominal box */
        .nominal-box {
            background-color: #eef2ff;
            border: 1px solid #c7d2fe;
            border-radius: 8px;
            padding: 14px 18px;
            margin-bottom: 18px;
            /* width: 100%; DIHAPUS */
        }
        .nominal-box table { width: 100%; }
        .nominal-label {
            font-size: 8px;
            color: #6b7280;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .nominal-amount {
            font-size: 24px;
            font-weight: bold;
            color: #002171;
        }
        .metode-label {
            font-size: 8px;
            color: #9ca3af;
            font-weight: bold;
            text-align: right;
            margin-bottom: 5px;
        }
        .metode-badge {
            display: inline-block;
            background-color: #002171;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }
        .metode-badge-tunai {
            display: inline-block;
            background-color: #6b7280;
            color: white;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 15px;
        }

        /* Garis putus-putus */
        .cut-line {
            border-top: 2px dashed #e5e7eb;
            margin: 0 -24px;
        }

        /* Footer */
        .footer {
            padding: 14px 24px 18px;
            /* width: 100%; DIHAPUS */
        }
        .footer table { width: 100%; }
        .footer-note {
            font-size: 8px;
            color: #9ca3af;
            line-height: 1.7;
            max-width: 220px;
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
        <div style="margin-bottom: 14px;">
            <div class="org-name">TPQ NURUL IMAN</div>
            <div class="org-sub">Taman Pendidikan Al-Qur'an</div>
        </div>
        
        <table width="100%" style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 10px;">
            <tr>
                <td align="left" style="width: 70%;">
                    <div class="doc-label">Dokumen Resmi</div>
                    <div class="doc-title">Bukti Pembayaran SPP</div>
                </td>
                <td align="right" valign="middle" style="width: 30%;">
                    <span class="badge-lunas">LUNAS</span>
                </td>
            </tr>
        </table>
    </div>

    {{-- BODY --}}
    <div class="body">

        {{-- No Bukti --}}
        <div class="no-bukti-bar">
            <table>
                <tr>
                    <td>
                        <div class="no-bukti-label">No. Bukti</div>
                        <div class="no-bukti-val">{{ $noBukti }}</div>
                    </td>
                    <td align="right">
                        <div class="tgl-cetak">Dicetak: {{ now()->format('d/m/Y H:i') }}</div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Data Santri --}}
        <div class="section-label">Data Santri</div>
        <table class="detail-table">
            <tr>
                <td colspan="2">
                    <div class="detail-label">Nama Santri & Wali</div>
                    <div class="detail-value">{{ $student->nama }}</div>
                    <div style="font-size: 10px; color: #4b5563; margin-top: 3px;">Wali: {{ Auth::user()->name }}</div>
                </td>
            </tr>
            <tr>
                <td>
                    <div class="detail-label">NIS</div>
                    <div class="detail-value-sm">{{ $student->nis }}</div>
                </td>
                <td>
                    <div class="detail-label">Guru TPQ</div>
                    <div class="detail-value-sm">{{ $student->guru_tpq ?? '—' }}</div>
                </td>
            </tr>
        </table>

        {{-- Detail Pembayaran --}}
        <div class="section-label">Detail Pembayaran</div>
        <table class="detail-table">
            <tr>
                <td>
                    <div class="detail-label">Periode SPP</div>
                    <div class="detail-value">{{ $namaBulanArr[$payment->bulan] ?? $payment->bulan }} {{ $payment->tahun }}</div>
                </td>
                <td>
                    <div class="detail-label">Tanggal Bayar</div>
                    <div class="detail-value-sm">{{ $payment->updated_at ? $payment->updated_at->format('d/m/Y') : $payment->created_at->format('d/m/Y') }}</div>
                </td>
            </tr>
        </table>

        {{-- Nominal --}}
        <div class="nominal-box">
            @php $isOffline = empty($payment->metode) || $payment->metode === 'Offline'; @endphp
            
            <table width="100%">
                <tr>
                    <td align="left" style="width: 50%;">
                        <div class="nominal-label">Jumlah Dibayar</div>
                        <div class="nominal-amount">Rp 30.000</div>
                    </td>
                    <td align="right" valign="middle" style="width: 50%;">
                        <div class="metode-label">Metode Pembayaran</div>
                        <div>
                            @if($isOffline)
                                <span class="metode-badge-tunai">Tunai / Offline</span>
                            @else
                                <span class="metode-badge">{{ $payment->metode }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
            </table>
        </div>

    </div>

    {{-- GARIS PUTUS --}}
    <div class="cut-line"></div>

    {{-- FOOTER --}}
    <div class="footer">
        <table>
            <tr>
                <td style="vertical-align:bottom;">
                    <div class="footer-note">
                        Bukti ini diterbitkan secara otomatis oleh sistem<br>
                        TPQ Nurul Iman dan sah sebagai tanda lunas.<br>
                        Simpan dokumen ini sebagai arsip pembayaran SPP Anda.
                    </div>
                </td>
                <td style="text-align:center; vertical-align:bottom; width:140px;">
                    <div class="ttd-box"></div>
                    <div class="ttd-label">Bendahara / Admin TPQ</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>