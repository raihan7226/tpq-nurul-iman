<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 space-y-4 md:space-y-0">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Laporan Kas Utama</h1>
                    <p class="text-gray-600 text-sm mt-1">Ringkasan aktivitas keuangan institusi periode akademik berjalan.</p>
                </div>
                
                <div class="flex items-center space-x-3">
                    <form action="{{ route('admin.laporan') }}" method="GET" class="flex bg-white border border-gray-300 rounded-lg shadow-sm overflow-hidden">
                        <select name="bulan" onchange="this.form.submit()" class="border-none text-sm text-gray-700 bg-transparent focus:ring-0 py-2.5 pl-4 pr-8 cursor-pointer">
                            @php
                                $months = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $bulanAktif == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        <div class="w-px bg-gray-300"></div>
                        <select name="tahun" onchange="this.form.submit()" class="border-none text-sm text-gray-700 bg-transparent focus:ring-0 py-2.5 pl-4 pr-8 cursor-pointer">
                            @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahunAktif == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </form>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.laporan.pdf', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif]) }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2.5 rounded-lg shadow-sm hover:bg-gray-50 font-bold text-sm transition flex items-center">
                            <svg class="w-4 h-4 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Ekspor PDF
                        </a>

                        <a href="{{ route('admin.laporan.excel', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif]) }}" class="bg-[#107c41] border border-[#107c41] text-white px-4 py-2.5 rounded-lg shadow-sm hover:bg-green-800 font-bold text-sm transition flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Ekspor Excel
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Total Pemasukan ({{ $namaBulan }})</p>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Rp {{ number_format($totalPemasukanBulanIni, 0, ',', '.') }}</h2>
                    <div class="border-t border-gray-100 pt-3">
                        <p class="text-xs text-gray-400">Terdiri dari SPP, Donasi, & Hibah</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 font-medium mb-1">Total Pengeluaran ({{ $namaBulan }})</p>
                    <h2 class="text-3xl font-bold text-gray-900 mb-4">Rp {{ number_format($totalPengeluaranBulanIni, 0, ',', '.') }}</h2>
                    <div class="border-t border-gray-100 pt-3">
                        <p class="text-xs text-gray-400">Gaji Guru, ATK, & Operasional</p>
                    </div>
                </div>

                <div class="bg-[#002171] rounded-xl shadow-md p-6 text-white flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.64-2.25 1.64-1.74 0-2.1-.96-2.17-1.92H8c.11 1.76 1.31 2.88 2.9 3.29V19h2.36v-1.67c1.65-.28 2.87-1.36 2.87-2.91.01-1.89-1.48-2.67-3.82-3.28z"></path></svg>
                    </div>
                    <div class="relative z-10 mb-4">
                        <div class="p-2 bg-white/20 rounded-lg inline-block text-white mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"></path></svg>
                        </div>
                        <p class="text-sm text-blue-100 font-medium mb-1">Saldo Akhir Keseluruhan</p>
                        <h2 class="text-4xl font-bold">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</h2>
                    </div>
                    <div class="relative z-10 border-t border-white/20 pt-3">
                        <p class="text-xs text-blue-200">Uang tunai tersedia di Kas Utama sistem.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 space-y-4 sm:space-y-0">
                    <h2 class="text-lg font-bold text-gray-900">Tren Keuangan (Tahun {{ $tahunAktif }})</h2>
                    
                    <div class="flex space-x-1 bg-gray-100 p-1.5 rounded-lg border border-gray-200">
                        <a href="{{ request()->fullUrlWithQuery(['semester' => 1]) }}" class="px-4 py-1.5 text-sm font-semibold rounded-md transition {{ $semesterAktif == 1 ? 'bg-white shadow-sm text-[#002171] border border-gray-200' : 'text-gray-500 hover:text-gray-700' }}">
                            Januari - Juni
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['semester' => 2]) }}" class="px-4 py-1.5 text-sm font-semibold rounded-md transition {{ $semesterAktif == 2 ? 'bg-white shadow-sm text-[#002171] border border-gray-200' : 'text-gray-500 hover:text-gray-700' }}">
                            Juli - Desember
                        </a>
                    </div>
                </div>
                <div class="w-full h-80">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 bg-gray-50/80 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="bg-green-100 text-green-600 rounded-full p-1 mr-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </div>
                            <h2 class="text-lg font-bold text-gray-800">Detail Pemasukan</h2>
                        </div>
                        <a href="{{ route('admin.pemasukan') }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kategori</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Transaksi</th>
                                <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($rincianPemasukan as $masuk)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-bold text-gray-800">{{ $masuk->kategori }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500">{{ $masuk->total_transaksi }} Kali</td>
                                    <td class="px-5 py-4 text-sm font-bold text-blue-600 text-right">Rp {{ number_format($masuk->total_nominal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-5 py-6 text-center text-sm text-gray-400">Belum ada pemasukan di bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 bg-gray-50/80 border-b border-gray-200 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="bg-red-100 text-red-600 rounded-full p-1 mr-3">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path></svg>
                            </div>
                            <h2 class="text-lg font-bold text-gray-800">Detail Pengeluaran</h2>
                        </div>
                        <a href="{{ route('admin.pengeluaran') }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-white">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kategori</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Transaksi</th>
                                <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($rincianPengeluaran as $keluar)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">
                                        <p class="text-sm font-bold text-gray-800">{{ $keluar->kategori }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500">{{ $keluar->total_transaksi }} Kali</td>
                                    <td class="px-5 py-4 text-sm font-bold text-red-600 text-right">Rp {{ number_format($keluar->total_nominal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-5 py-6 text-center text-sm text-gray-400">Belum ada pengeluaran di bulan ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('financeChart').getContext('2d');
            
            // Mengambil data dari backend Laravel yang sudah dikirimkan
            const labels = @json($chartLabels);
            const dataPemasukan = @json($chartPemasukan);
            const dataPengeluaran = @json($chartPengeluaran);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: dataPemasukan,
                            backgroundColor: '#002171',
                            borderRadius: 4,
                            barPercentage: 0.6,
                            categoryPercentage: 0.8
                        },
                        {
                            label: 'Pengeluaran',
                            data: dataPengeluaran,
                            backgroundColor: '#cbd5e1', // Abu-abu elegan
                            borderRadius: 4,
                            barPercentage: 0.6,
                            categoryPercentage: 0.8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: { usePointStyle: true, boxWidth: 8 }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) { label += ': Rp '; }
                                    if (context.parsed.y !== null) {
                                        label += new Intl.NumberFormat('id-ID').format(context.parsed.y);
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            // 1. TAMBAHKAN INI: Paksa batas atas minimal 1 Juta jika data kosong
                            suggestedMax: 1000000, 
                            grid: { borderDash: [4, 4], color: '#e2e8f0', drawBorder: false },
                            ticks: {
                                // 2. TAMBAHKAN INI: Larang Chart.js membuat angka desimal otomatis
                                precision: 0, 
                                callback: function(value) {
                                    if(value === 0) return '0';
                                    
                                    // 3. Batasi desimal maksimal 2 angka di belakang koma untuk merapikan
                                    let inJuta = value / 1000000;
                                    return 'Rp ' + Number(inJuta.toFixed(2)) + ' Jt';
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>