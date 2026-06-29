<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ===== HEADER ===== --}}
            <div class="mb-8 border-b border-gray-200 pb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-xs text-gray-500 font-bold tracking-wider mb-1 uppercase">Portal Wali Santri</div>
                    <h1 class="text-3xl font-bold text-gray-900">Rekap Pembayaran SPP</h1>
                    <p class="text-gray-600 text-sm mt-1">Riwayat lengkap pembayaran SPP anak Anda beserta bukti cetakan.</p>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>
                    @if($riwayat->where('status','Sudah Lunas')->count() > 0)
                    <a href="{{ route('ortu.rekap.pdf.semua') }}" target="_blank"
                       class="inline-flex items-center px-4 py-2 bg-[#002171] text-white text-sm font-semibold rounded-lg hover:bg-blue-900 transition shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Download Rekap PDF
                    </a>
                    @endif
                </div>
            </div>

            {{-- ===== KARTU INFO SISWA + STATISTIK ===== --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                {{-- Info Siswa --}}
                <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center gap-4">
                    <div class="h-14 w-14 bg-blue-100 rounded-xl flex items-center justify-center text-blue-700 font-bold text-2xl shadow-inner flex-shrink-0">
                        {{ substr($student->nama, 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <h2 class="text-base font-bold text-gray-900 truncate">{{ $student->nama }}</h2>
                        <p class="text-sm text-gray-600 mt-1">
                            Nama Wali: <span class="font-semibold text-gray-900">{{ Auth::user()->name }}</span>
                        </p>
                        <p class="text-xs text-gray-500 mb-0.5">NIS: <span class="font-semibold text-gray-700">{{ $student->nis }}</span></p>
                        <p class="text-xs text-gray-500">Guru TPQ: <span class="font-semibold text-gray-700">{{ $student->guru_tpq ?? '-' }}</span></p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-0.5">SPP / Bulan</p>
                        <p class="text-sm font-bold text-[#002171]">Rp 30.000</p>
                    </div>
                </div>

                {{-- Stat: Total Lunas --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Lunas</span>
                        <div class="w-9 h-9 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalBayar }} <span class="text-sm font-medium text-gray-500">Bulan</span></p>
                        <p class="text-xs text-gray-400 mt-0.5">Total: <span class="font-semibold text-green-600">Rp {{ number_format($totalNominal, 0, ',', '.') }}</span></p>
                    </div>
                </div>

                {{-- Stat: Tunggakan --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">Tunggakan</span>
                        <div class="w-9 h-9 {{ $totalTunggakan > 0 ? 'bg-red-100' : 'bg-gray-100' }} rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 {{ $totalTunggakan > 0 ? 'text-red-500' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-2xl font-bold {{ $totalTunggakan > 0 ? 'text-red-600' : 'text-gray-900' }}">
                            {{ $totalTunggakan }} <span class="text-sm font-medium text-gray-500">Bulan</span>
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            @if($totalTunggakan > 0)
                                <span class="text-red-500 font-semibold">Rp {{ number_format($totalTunggakan * 30000, 0, ',', '.') }}</span> belum terbayar
                            @else
                                <span class="text-green-600 font-semibold">Semua lunas ✓</span>
                            @endif
                        </p>
                    </div>
                </div>

            </div>

            {{-- ===== TABEL RIWAYAT ===== --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

                {{-- Header tabel --}}
                <div class="px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                    <div>
                        <h2 class="text-base font-bold text-gray-800">Riwayat Pembayaran SPP</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Klik tombol <span class="font-semibold text-blue-600">Cetak Bukti</span> untuk mencetak atau mengunduh PDF per transaksi.</p>
                    </div>
                    {{-- Filter tahun --}}
                    <div class="flex items-center gap-2">
                        <label for="filterTahun" class="text-xs text-gray-500 font-medium">Tahun:</label>
                        <select id="filterTahun" onchange="filterTable()"
                                class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-gray-50">
                            <option value="semua">Semua</option>
                            @php
                                $tahunList = $riwayat->pluck('tahun')->unique()->sortDesc();
                            @endphp
                            @foreach($tahunList as $th)
                                <option value="{{ $th }}" {{ $th == $tahunIni ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100" id="tabelRekap">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Periode</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nominal</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Metode</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tgl. Bayar</th>
                                <th class="px-5 py-3.5 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50" id="bodyTabel">
                            @forelse($riwayat as $index => $item)
                                <tr class="hover:bg-blue-50/30 transition row-data" data-tahun="{{ $item->tahun }}">
                                    <td class="px-5 py-4 text-sm text-gray-400 font-medium">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-gray-800">{{ $namaBulanArr[$item->bulan] ?? $item->bulan }}</p>
                                                <p class="text-xs text-gray-400">{{ $item->tahun }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="text-sm font-semibold text-[#002171]">Rp 30.000</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($item->status == 'Sudah Lunas')
                                            @if($item->metode == 'Offline' || empty($item->metode))
                                                <span class="inline-flex items-center px-2.5 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-md">
                                                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-1.5"></span>Tunai
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-md border border-blue-200">
                                                    <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5"></span>{{ $item->metode }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-gray-300 text-xs italic">—</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        @if($item->status == 'Sudah Lunas')
                                            <span class="inline-flex items-center px-2.5 py-1 bg-green-100 text-green-700 text-[11px] font-bold rounded uppercase tracking-wider">
                                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Lunas
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 bg-red-100 text-red-600 text-[11px] font-bold rounded uppercase tracking-wider">
                                                Belum Bayar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500">
                                        @if($item->status == 'Sudah Lunas' && $item->updated_at)
                                            {{ $item->updated_at->format('d/m/Y') }}
                                        @else
                                            <span class="text-gray-300 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($item->status == 'Sudah Lunas')
                                            <a href="{{ route('ortu.rekap.pdf', $item->id) }}" target="_blank"
                                               title="Cetak / Download Bukti Pembayaran"
                                               class="inline-flex items-center px-3 py-1.5 bg-[#002171] hover:bg-blue-900 text-white text-xs font-semibold rounded-lg transition gap-1.5 shadow-sm">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                                </svg>
                                                Cetak Bukti
                                            </a>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-400 text-xs font-medium rounded-lg cursor-not-allowed">
                                                Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center gap-2">
                                            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            <p class="text-sm text-gray-400">Belum ada riwayat pembayaran yang tercatat.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Footer info --}}
                @if($riwayat->count() > 0)
                <div class="px-6 py-3 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <p class="text-xs text-gray-400">
                        Menampilkan <span id="jumlahTampil" class="font-semibold text-gray-600">{{ $riwayat->count() }}</span> dari {{ $riwayat->count() }} transaksi
                    </p>
                    <p class="text-xs text-gray-400">
                        * Hanya pembayaran <span class="font-semibold text-green-600">Lunas</span> yang dapat dicetak buktinya
                    </p>
                </div>
                @endif

            </div>

            {{-- ===== INFO PANEL ===== --}}
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-blue-800 mb-1">Panduan Mencetak Bukti Pembayaran</p>
                    <ul class="text-xs text-blue-700 space-y-0.5 list-disc list-inside">
                        <li>Klik tombol <span class="font-bold">Cetak Bukti</span> pada baris pembayaran yang sudah lunas untuk membuka halaman cetak.</li>
                        <li>Klik tombol <span class="font-bold">Download Rekap PDF</span> di atas untuk mengunduh rekap seluruh pembayaran sekaligus.</li>
                        <li>Simpan file PDF sebagai arsip bukti pembayaran SPP anak Anda.</li>
                        <li>Jika ada perbedaan data, hubungi admin TPQ Nurul Iman.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

    <script>
        function filterTable() {
            const tahun = document.getElementById('filterTahun').value;
            const rows  = document.querySelectorAll('.row-data');
            let tampil  = 0;

            rows.forEach(function(row) {
                if (tahun === 'semua' || row.dataset.tahun === tahun) {
                    row.style.display = '';
                    tampil++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('jumlahTampil').textContent = tampil;
        }

        // Auto filter ke tahun sekarang saat load
        document.addEventListener('DOMContentLoaded', function () {
            filterTable();
        });
    </script>
</x-app-layout>
