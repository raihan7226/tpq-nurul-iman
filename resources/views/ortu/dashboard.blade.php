<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-8 border-b border-gray-200 pb-4">
                <div class="text-xs text-gray-500 font-bold tracking-wider mb-1 uppercase">Portal Wali Santri</div>
                <h1 class="text-3xl font-bold text-gray-900">Halaman Pembayaran SPP</h1>
                <p class="text-gray-600 text-sm mt-1">Kelola uang sekolah dan pantau catatan SPP anak Anda dengan efisien.</p>
            </div>

            <div class="flex flex-col lg:flex-row gap-6">
                <div class="w-full lg:w-1/3 space-y-6">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center space-x-4 mb-6">
                            <div class="h-16 w-16 bg-blue-100 rounded-lg flex items-center justify-center text-blue-700 font-bold text-2xl shadow-inner">
                                {{ substr($student->nama, 0, 1) }}
                            </div>
                            <div>
                                <h2 class="text-lg font-bold text-gray-900">{{ $student->nama }}</h2>
                                <p class="text-sm text-gray-600 mt-1">
                                    Nama Wali: <span class="font-semibold text-gray-900">{{ Auth::user()->name }}</span>
                                </p>
                                <p class="text-sm text-gray-500 mb-1">ID Siswa: {{ $student->nis }}</p>
                                <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-full">
                                    Guru: {{ $student->guru_tpq }}
                                </span>
                            </div>
                        </div>
                        <div class="border-t border-gray-100 pt-4 flex justify-between items-end">
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">SPP Per Bulan</p>
                                <p class="text-lg font-bold text-[#002171]">Rp 30.000</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-1">Terdaftar Sejak</p>
                                <p class="text-sm font-semibold text-gray-700">{{ $student->created_at ? $student->created_at->format('M Y') : 'Awal Tahun' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#1e3aa8] rounded-xl shadow-md p-6 text-white relative overflow-hidden">
                        <div class="relative z-10">
                            <div class="flex justify-between items-start mb-3">
                                <h2 class="text-xl font-bold">Tagihan Online</h2>
                                <svg class="w-6 h-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>

                            @if($totalBulanTunggakan > 0)
                                <p class="text-blue-100 text-sm mb-4">
                                    Ditemukan tagihan / tunggakan sebanyak <span class="bg-red-500 text-white px-1.5 py-0.5 rounded font-bold">{{ $totalBulanTunggakan }} Bulan</span> yang belum terlunasi.
                                </p>
                                
                                <div class="space-y-3 pt-2">
                                    
                                    <button type="button" onclick="prosesBayar('single')" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-lg font-semibold text-xs border border-blue-400 shadow-inner transition flex justify-center items-center">
                                        Opsi 1: Bayar Bulan {{ $bulanEceranData['bulan_id'] }} Saja (Rp 30.000)
                                    </button>

                                    @if($totalBulanTunggakan > 1)
                                    <button type="button" onclick="prosesBayar('all')" class="w-full bg-white text-[#1e3aa8] py-3 rounded-lg font-bold text-sm shadow-sm hover:bg-gray-100 transition flex justify-center items-center">
                                        <svg class="w-5 h-5 mr-1.5 text-green-600" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z"></path><path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd"></path></svg>
                                        Opsi 2: Bayar Semua Sekaligus (Rp {{ number_format($totalNominalTunggakan, 0, ',', '.') }})
                                    </button>
                                    @endif

                                </div>
                            @else
                                <div class="flex items-center space-x-2 my-2">
                                    <svg class="w-6 h-6 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <h3 class="text-lg font-bold">SPP Anda Aman!</h3>
                                </div>
                                <p class="text-green-100 text-xs">Seluruh kewajiban pembayaran SPP hingga bulan ini sudah lunas.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="p-5 border-b border-gray-100 flex justify-between items-center bg-white">
                            <h2 class="text-lg font-bold text-gray-800">Histori Pembayaran</h2>
                        </div>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100">
                                <thead class="bg-gray-50/50">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Bulan Tagihan</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nominal</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Metode</th>
                                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse($riwayat as $index => $item)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 text-sm text-gray-500">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                            <td class="px-6 py-4 text-sm font-bold text-gray-800">
                                                @php
                                                    $namaBulanArr = ['January'=>'Januari', 'February'=>'Februari', 'March'=>'Maret', 'April'=>'April', 'May'=>'Mei', 'June'=>'Juni', 'July'=>'Juli', 'August'=>'Agustus', 'September'=>'September', 'October'=>'Oktober', 'November'=>'November', 'December'=>'Desember'];
                                                @endphp
                                                {{ $namaBulanArr[$item->bulan] ?? $item->bulan }} {{ $item->tahun }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-medium text-[#002171]">Rp 30.000</td>
                                            <td class="px-6 py-4 text-sm">
                                                @if($item->status == 'Sudah Lunas')
                                                    @if($item->metode == 'Offline' || empty($item->metode))
                                                        <span class="px-2.5 py-1 bg-gray-100 text-gray-700 text-xs font-semibold rounded-md inline-flex items-center">
                                                            <span class="w-1.5 h-1.5 bg-gray-500 rounded-full mr-1.5"></span>Offline / Tunai
                                                        </span>
                                                    @else
                                                        <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-semibold rounded-md border border-blue-200 inline-flex items-center">
                                                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-1.5"></span>{{ $item->metode }}
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-gray-400 italic text-xs">Belum Ada</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4">
                                                @if($item->status == 'Sudah Lunas')
                                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-[11px] font-bold tracking-wider rounded uppercase">LUNAS</span>
                                                @else
                                                    <span class="px-3 py-1 bg-red-100 text-red-600 text-[11px] font-bold tracking-wider rounded uppercase">BELUM BAYAR</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada histori pembayaran yang tercatat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="Mid-client-moADJaxG2inFw1AY"></script>
    
    <script>
        // Data pendukung yang disiapkan dari Laravel untuk digunakan Javascript
        const totalNominal = "{{ $totalNominalTunggakan ?? 0 }}";
        const bulanEceranEn = "{{ $bulanEceranData['bulan_en'] ?? '' }}";
        const bulanEceranId = "{{ $bulanEceranData['bulan_id'] ?? '' }}";
        const tahunBerjalan = "{{ $tahunIni ?? date('Y') }}";
        // Convert PHP array ke format JSON agar bisa dibaca Javascript
        const dataSemuaTunggakan = {!! isset($daftarTunggakan) ? json_encode($daftarTunggakan) : '[]' !!};

        // Fungsi Global yang dipanggil saat tombol diklik
        function prosesBayar(jenisPilihan) {
            
            let nominalKirim = 30000;
            if(jenisPilihan === 'all') {
                nominalKirim = parseInt(totalNominal);
            }

            // AJAX 1: Minta snap token dari Controller
            fetch('{{ route("ortu.bayar.token") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    jenis: jenisPilihan,
                    total_nominal: nominalKirim
                })
            })
            .then(response => {
                if(!response.ok) throw new Error("Gagal mengambil token");
                return response.json();
            })
            .then(data => {
                if(data.token) {
                    // Memicu jendela popup Midtrans
                    window.snap.pay(data.token, {
                        onSuccess: function(result){
                            
                            // Mendeteksi metode bayar
                            let paymentMethod = 'Online Payment';
                            if (result.payment_type === 'bank_transfer') {
                                paymentMethod = 'Transfer ' + (result.va_numbers ? result.va_numbers[0].bank.toUpperCase() : 'BANK');
                            } else if (result.payment_type === 'qris') {
                                paymentMethod = 'QRIS';
                            } else if (result.payment_type === 'gopay' || result.payment_type === 'shopeepay') {
                                paymentMethod = result.payment_type.charAt(0).toUpperCase() + result.payment_type.slice(1);
                            } else if (result.payment_type === 'cstore') {
                                paymentMethod = result.store ? result.store.toUpperCase() : 'Minimarket';
                            } else {
                                paymentMethod = result.payment_type.replace(/_/g, ' ').toUpperCase();
                            }

                            // AJAX 2: Konfirmasi Pelunasan ke Database
                            fetch('{{ route("ortu.bayar.sukses") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({
                                    jenis: jenisPilihan,
                                    metode: paymentMethod,
                                    // Data untuk Opsi 1
                                    bulan_eceran_en: bulanEceranEn,
                                    bulan_eceran_id: bulanEceranId,
                                    tahun: tahunBerjalan,
                                    // Data untuk Opsi 2
                                    tunggakan_data: dataSemuaTunggakan
                                })
                            }).then(() => {
                                alert("Pembayaran Berhasil! Tagihan telah dilunasi di sistem.");
                                window.location.reload();
                            });
                        },
                        onPending: function(result) { alert("Menunggu Anda menyelesaikan pembayaran."); },
                        onError: function(result) { alert("Transaksi gagal diproses."); },
                        onClose: function() { console.log("Jendela ditutup."); }
                    });
                } else {
                    alert("Gagal mendapatkan kunci pembayaran dari server.");
                }
            })
            .catch(error => {
                console.error(error);
                alert("Terjadi kesalahan jaringan.");
            });
        }
    </script>
</x-app-layout>