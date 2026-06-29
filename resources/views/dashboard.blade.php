<x-app-layout>
    <div x-data="{ confirmModal: false, studentName: '', actionUrl: '' }" class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex justify-between items-start mb-6">
                <div>
                    <div class="text-sm text-gray-500">Dashboard > <span class="text-[#002171] font-semibold">Rekam SPP</span></div>
                    <h1 class="text-2xl font-bold text-gray-900 mt-1">Pelacakan SPP Bulanan</h1>
                    <p class="text-gray-600 text-sm mt-1">Kelola dan pantau pembayaran SPP siswa. Gunakan pembaruan manual untuk transaksi tunai atau lihat log sistem otomatis.</p>
                </div>
            </div>

            <div class="flex space-x-4 mb-8">
                <form action="{{ route('dashboard') }}" method="GET" class="bg-white border border-gray-200 rounded-lg p-4 flex-grow flex items-end space-x-3 shadow-sm">
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Filter Guru TPQ</label>
                        <select name="guru_tpq" class="w-full border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm shadow-sm">
                            <option value="Semua Guru">Semua Guru</option>
                            @foreach($listGuru as $guru)
                                <option value="{{ $guru }}" {{ $guruAktif == $guru ? 'selected' : '' }}>{{ $guru }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Bulan</label>
                        <select name="bulan" class="w-full border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm shadow-sm">
                            @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $m)
                                <option value="{{ $m }}" {{ $bulanAktif == $m ? 'selected' : '' }}>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-1">
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tahun</label>
                        <select name="tahun" class="w-full border-gray-300 rounded-md bg-gray-50 focus:ring-blue-500 focus:border-blue-500 text-gray-700 text-sm shadow-sm">
                            @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahunAktif == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <button type="submit" class="bg-[#d0e1fd] text-[#002171] px-5 py-2.5 rounded-md font-semibold hover:bg-blue-200 transition shadow-sm text-sm">Terapkan</button>
                    </div>
                </form>

                <div class="bg-[#002171] rounded-lg p-4 text-white w-40 shadow-sm flex flex-col justify-center">
                    <div class="text-xs font-bold tracking-wider mb-1 opacity-90">TOTAL TERBAYAR</div>
                    <div class="text-3xl font-bold mb-3">{{ $persenTerbayar }}%</div>
                    <div class="w-full bg-blue-900 rounded-full h-1">
                        <div class="bg-white h-1 rounded-full" style="width: {{ $persenTerbayar }}%"></div>
                    </div>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-4 w-40 shadow-sm flex flex-col justify-center">
                    <div class="text-xs font-bold text-gray-500 tracking-wider mb-1 uppercase">Belum Lunas</div>
                    <div class="text-3xl font-bold text-[#c62828]">{{ $belumBayarCount }}</div>
                    <div class="text-xs text-gray-500 mt-1">Siswa tersisa</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID Siswa (NIS)</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Guru</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status SPP</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi / Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($students as $index => $siswa)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#002171]">{{ $siswa->nis }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $siswa->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $siswa->guru_tpq ?? '-' }}</td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($siswa->status_spp === 'Sudah Lunas')
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Sudah Lunas</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Belum Lunas</span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if($siswa->status_spp === 'Belum Lunas')
                                        <button @click.prevent="confirmModal = true; studentName = '{{ addslashes($siswa->nama) }}'; actionUrl = '{{ route('admin.spp.lunas', $siswa->id) }}'" 
                                                class="text-[#002171] hover:text-blue-900 bg-blue-50 px-3 py-1.5 rounded transition font-semibold border border-blue-200 shadow-sm">
                                            Ubah Lunas (Tunai)
                                        </button>
                                    @else
                                        @if(empty($siswa->metode_pembayaran) || $siswa->metode_pembayaran === 'Offline')
                                            <span class="text-gray-500 text-xs font-semibold bg-gray-100 px-2 py-1 rounded border border-gray-200">Via Admin (Offline)</span>
                                        @else
                                            <span class="text-green-600 text-xs font-bold bg-green-50 px-2 py-1 rounded border border-green-200">Via Online ({{ $siswa->metode_pembayaran }})</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-6 text-center text-sm text-gray-500">Tidak ada data siswa pada filter ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="confirmModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 transition-opacity" style="display: none;"></div>
        <div x-show="confirmModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4"
             x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-90" x-transition:enter-end="opacity-100 transform scale-100">
            
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto overflow-hidden">
                <div class="px-6 py-5 text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                        <svg class="h-6 w-6 text-[#002171]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Pembayaran</h3>
                    <p class="text-sm text-gray-500">Apakah Anda yakin ingin mengubah status SPP <br><span class="font-bold text-[#002171]" x-text="studentName"></span><br> menjadi <span class="font-bold text-green-600">Sudah Lunas</span>?</p>
                </div>
                
                <div class="px-6 py-4 bg-gray-50 flex justify-center space-x-3">
                    <button @click="confirmModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 font-medium text-sm transition">Batal</button>
                    <form :action="actionUrl" method="POST">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $bulanAktif }}">
                        <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                        <button type="submit" class="px-4 py-2 bg-[#002171] text-white rounded-lg hover:bg-blue-900 font-medium text-sm transition shadow-sm">Ya, Ubah Lunas</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>