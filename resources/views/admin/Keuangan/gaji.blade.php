<x-app-layout>
    <div x-data="{ 
        openAddModal: false, 
        openEditModal: false,
        confirmPayModal: false,
        currentData: { id: '', nip: '', nama: '' },
        payData: { id: '', nama: '', actionUrl: '' },
        
        setEditData(item) {
            this.currentData = { id: item.id, nip: item.nip, nama: item.nama };
            this.openEditModal = true;
        },
        
        setPayData(item, url) {
            this.payData = { id: item.id, nama: item.nama, actionUrl: url };
            this.confirmPayModal = true;
        }
    }" class="py-8 bg-gray-50 min-h-screen">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm font-medium">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-between items-end mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-[#002171]">Pencatatan Gaji Guru</h1>
                    <p class="text-gray-600 text-sm mt-1">Manajemen payroll dan status pembayaran tenaga pendidik periode {{ $namaBulan }} {{ $tahunAktif }}.</p>
                </div>
                <button @click="openAddModal = true" class="bg-white border border-gray-300 text-gray-700 px-5 py-2.5 rounded-lg shadow-sm hover:bg-gray-50 font-bold text-sm transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Guru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Anggaran Gaji</h3>
                        <div class="p-2 bg-blue-50 text-[#002171] rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-extrabold text-[#002171]">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h2>
                    <p class="text-xs text-gray-500 mt-2">Berdasarkan Rp200.000/Bulan per Guru</p>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider">Status Pembayaran</h3>
                        <div class="p-1 border border-gray-200 rounded-full text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-extrabold text-gray-800">{{ $sudahBayarCount }} / {{ $totalGuru }} Guru</h2>
                    <div class="w-full bg-gray-200 rounded-full h-2 mt-3">
                        @php $persen = $totalGuru > 0 ? ($sudahBayarCount / $totalGuru) * 100 : 0; @endphp
                        <div class="bg-[#002171] h-2 rounded-full" style="width: {{ $persen }}%"></div>
                    </div>
                </div>

                <div class="bg-[#002171] rounded-xl shadow-md p-6 text-white flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.64-2.25 1.64-1.74 0-2.1-.96-2.17-1.92H8c.11 1.76 1.31 2.88 2.9 3.29V19h2.36v-1.67c1.65-.28 2.87-1.36 2.87-2.91.01-1.89-1.48-2.67-3.82-3.28z"></path></svg>
                    </div>
                    <div class="relative z-10">
                        <h3 class="text-xs font-bold text-blue-200 uppercase tracking-wider mb-2">Menunggu Pembayaran</h3>
                        <h2 class="text-3xl font-extrabold">Rp {{ number_format($menungguPembayaran, 0, ',', '.') }}</h2>
                        <p class="text-sm text-blue-100 mt-2">Segera selesaikan pembayaran untuk {{ $belumBayarCount }} guru yang tersisa.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-white space-y-3 md:space-y-0">
                    <form action="{{ route('admin.gaji') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari Nama / NIP..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-[#002171] focus:border-[#002171] w-48">
                        </div>
                        
                        <select name="bulan" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm text-gray-600 bg-gray-50 focus:ring-[#002171]">
                            @php
                                $months = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $bulanAktif == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>

                        <select name="tahun" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm text-gray-600 bg-gray-50 focus:ring-[#002171]">
                            @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahunAktif == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="hidden">Filter</button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Guru</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID / NIP</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Gaji Pokok</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse ($teachers as $index => $guru)
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $teachers->firstItem() + $index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-bold text-gray-900">{{ $guru->nama }}</div>
                                        <div class="text-[10px] text-gray-400 uppercase tracking-wider mt-0.5">Guru TPQ</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $guru->nip }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        Rp {{ number_format($gajiTetap, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($guru->status_gaji === 'Sudah Dibayar')
                                            <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded bg-blue-100 text-blue-700 uppercase">SUDAH</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded bg-red-100 text-red-700 uppercase">BELUM</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium flex justify-center items-center space-x-3">
                                        
                                        @if($guru->status_gaji === 'Belum Dibayar')
                                            <button @click.prevent="setPayData({{ json_encode($guru) }}, '{{ route('admin.gaji.bayar', $guru->id) }}')" class="bg-[#002171] text-white px-3 py-1.5 rounded text-xs font-bold hover:bg-blue-900 transition shadow-sm">
                                                Bayar Gaji
                                            </button>
                                        @else
                                            <span class="text-green-600 text-xs font-bold px-3 py-1.5 bg-green-50 rounded border border-green-100">✓ Lunas</span>
                                        @endif

                                        <div class="flex space-x-2 pl-3 border-l border-gray-200">
                                            <button @click="setEditData({{ json_encode($guru) }})" class="text-gray-400 hover:text-indigo-600 transition" title="Edit Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <form action="{{ route('admin.gaji.destroy', $guru->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus guru ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Data">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada data guru yang terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100">
                    {{ $teachers->links() }}
                </div>
            </div>
        </div>

        <div x-show="openAddModal || openEditModal || confirmPayModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 transition-opacity" style="display: none;"></div>

        <div x-show="openAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-[#002171]">Tambah Data Guru</h3>
                    <button @click="openAddModal = false" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <form action="{{ route('admin.gaji.store') }}" method="POST" class="px-6 py-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">ID / NIP (Hanya Angka)</label>
                        <input type="text" name="nip" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50">
                    </div>
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-4">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium text-sm transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-[#002171] text-white rounded-lg hover:bg-blue-900 font-bold text-sm transition shadow-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-indigo-700">Edit Data Guru</h3>
                    <button @click="openEditModal = false" class="text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                <form :action="'{{ url('admin/gaji-guru') }}/' + currentData.id" method="POST" class="px-6 py-5 space-y-4">
                    @csrf
                    @method('PUT') 
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">ID / NIP (Hanya Angka)</label>
                        <input type="text" name="nip" x-model="currentData.nip" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama" x-model="currentData.nama" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-gray-50">
                    </div>
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-4">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium text-sm transition">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-bold text-sm transition shadow-sm">Simpan Edit</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="confirmPayModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto overflow-hidden">
                <div class="px-6 py-5 text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 mb-4">
                        <svg class="h-6 w-6 text-[#002171]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Pencairan Gaji</h3>
                    <p class="text-sm text-gray-500">Anda akan mencairkan gaji sebesar <b>Rp 200.000</b> kepada <span class="font-bold text-[#002171]" x-text="payData.nama"></span>.</p>
                    <p class="text-xs text-red-500 mt-2">*Tindakan ini akan otomatis memotong Saldo Kas Anda.</p>
                </div>
                
                <div class="px-6 py-4 bg-gray-50 flex justify-center space-x-3">
                    <button @click="confirmPayModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 font-medium text-sm transition">Batal</button>
                    <form :action="payData.actionUrl" method="POST">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $bulanAktif }}">
                        <input type="hidden" name="tahun" value="{{ $tahunAktif }}">
                        <button type="submit" class="px-4 py-2 bg-[#002171] text-white rounded-lg hover:bg-blue-900 font-medium text-sm transition shadow-sm">Ya, Bayarkan Gaji</button>
                    </form>
                </div>
            </div>
        </div>
        
    </div>
</x-app-layout>