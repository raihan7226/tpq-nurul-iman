<x-app-layout>
    <div x-data="{ 
        openAddModal: false, 
        openEditModal: false,
        currentData: { id: '', kategori: '', tanggal: '', nominal: '', deskripsi: '', bukti_file: '' },
        setEditData(item) {
            this.currentData = {
                id: item.id,
                kategori: item.kategori,
                tanggal: item.tanggal,
                nominal: item.nominal,
                deskripsi: item.deskripsi,
                bukti_file: item.bukti_file
            };
            this.openEditModal = true;
        }
    }" class="py-8 bg-gray-50 min-h-screen">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm">
                    <ul class="list-disc pl-5 text-sm font-medium">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-6">
                <div class="text-sm text-gray-500 mb-1">Income > <span class="text-[#002171] font-semibold">Pemasukan Luar</span></div>
                <h1 class="text-2xl font-bold text-gray-900">Pencatatan Pemasukan</h1>
                <p class="text-gray-600 text-sm mt-1">Kelola data SPP bulanan, hadiah lomba, donasi, dan dana lainnya secara terpusat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-center">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-sm font-bold text-gray-500">Total Pemasukan {{ $namaBulan }}</h3>
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-extrabold text-[#002171]">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</h2>
                    <p class="text-xs text-gray-400 mt-2 flex items-center">
                        <svg class="w-3 h-3 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                        Sesuai filter bulan & tahun
                    </p>
                </div>

                <div class="md:col-span-2 bg-[#1e3a8a] rounded-xl shadow-md p-6 relative overflow-hidden text-white flex flex-col justify-center">
                    <div class="absolute right-0 top-0 opacity-10 transform translate-x-4 -translate-y-4">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.31-8.86c-1.77-.45-2.34-.94-2.34-1.67 0-.84.79-1.43 2.1-1.43 1.38 0 1.9.66 1.94 1.64h1.71c-.05-1.34-.87-2.57-2.49-2.97V5H10.9v1.69c-1.51.32-2.72 1.3-2.72 2.81 0 1.79 1.49 2.69 3.66 3.21 1.95.46 2.34 1.15 2.34 1.87 0 .53-.39 1.64-2.25 1.64-1.74 0-2.1-.96-2.17-1.92H8c.11 1.76 1.31 2.88 2.9 3.29V19h2.36v-1.67c1.65-.28 2.87-1.36 2.87-2.91.01-1.89-1.48-2.67-3.82-3.28z"></path></svg>
                    </div>
                    
                    <div class="relative z-10">
                        <h2 class="text-xl font-bold mb-2">Tambah Catatan Baru</h2>
                        <p class="text-blue-100 text-sm mb-5 w-3/4">Masukkan detail pemasukan dari sumber eksternal beserta bukti penerimaan dananya.</p>
                        <button @click="openAddModal = true" class="bg-white text-[#1e3a8a] px-5 py-2.5 rounded-lg font-bold text-sm shadow-sm hover:bg-blue-50 transition flex items-center w-max">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Mulai Pencatatan
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-white space-y-3 md:space-y-0">
                    
                    <form action="{{ route('admin.pemasukan') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <select name="kategori" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm focus:ring-[#002171] focus:border-[#002171] text-gray-600 bg-gray-50">
                            <option value="Semua Kategori" {{ request('kategori') == 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                            <option value="SPP" {{ request('kategori') == 'SPP' ? 'selected' : '' }}>SPP</option>
                            <option value="Donasi" {{ request('kategori') == 'Donasi' ? 'selected' : '' }}>Donasi</option>
                            <option value="Hadiah Lomba" {{ request('kategori') == 'Hadiah Lomba' ? 'selected' : '' }}>Hadiah Lomba</option>
                            <option value="Dana Kabupaten" {{ request('kategori') == 'Dana Kabupaten' ? 'selected' : '' }}>Dana Kabupaten</option>
                            <option value="Lain-lain" {{ request('kategori') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                        </select>

                        <select name="bulan" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm focus:ring-[#002171] focus:border-[#002171] text-gray-600 bg-gray-50">
                            @php
                                $months = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $bulanAktif == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>

                        <select name="tahun" onchange="this.form.submit()" class="border-gray-300 rounded-lg text-sm focus:ring-[#002171] focus:border-[#002171] text-gray-600 bg-gray-50">
                            @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahunAktif == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </form>

                    <div class="flex space-x-2 w-full md:w-auto">
                        <a href="{{ route('admin.pemasukan.pdf', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif, 'kategori' => request('kategori')]) }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:bg-gray-50 font-bold text-sm transition flex items-center justify-center flex-1 md:flex-none">
                            <svg class="w-4 h-4 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            PDF
                        </a>
                        <a href="{{ route('admin.pemasukan.excel', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif, 'kategori' => request('kategori')]) }}" class="bg-[#107c41] border border-[#107c41] text-white px-4 py-2 rounded-lg shadow-sm hover:bg-green-800 font-bold text-sm transition flex items-center justify-center flex-1 md:flex-none">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Excel
                        </a>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Keterangan Sumber</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Bukti</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse ($pemasukan as $index => $item)
                                <tr class="hover:bg-blue-50/30 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $pemasukan->firstItem() + $index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->kategori == 'SPP')
                                            <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded bg-blue-100 text-blue-700 uppercase">SPP Bulanan</span>
                                        @elseif($item->kategori == 'Donasi')
                                            <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded bg-green-100 text-green-700 uppercase">Donasi</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded bg-purple-100 text-purple-700 uppercase">{{ $item->kategori }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate" title="{{ $item->deskripsi }}">
                                        {{ $item->deskripsi }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($item->bukti_file)
                                            <a href="{{ asset('storage/' . $item->bukti_file) }}" target="_blank" class="inline-flex items-center px-2.5 py-1.5 border border-gray-300 shadow-sm text-xs font-bold rounded text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition">
                                                <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                                Lihat
                                            </a>
                                        @else
                                            <span class="text-gray-400 text-xs italic">-</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium flex justify-center space-x-2">
                                        @if($item->kategori == 'SPP')
                                            <span class="text-gray-400 text-xs italic mt-2">Auto-Sync SPP</span>
                                        @else
                                            <button @click="setEditData({{ json_encode($item) }})" class="text-gray-400 hover:text-indigo-600 transition" title="Edit Data">
                                                <svg class="w-5 h-5 mt-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>

                                            <form action="{{ route('admin.pemasukan.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Peringatan: Apakah Anda yakin ingin menghapus data pemasukan beserta file buktinya?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus Data">
                                                    <svg class="w-5 h-5 mt-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada transaksi pemasukan yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100">
                    {{ $pemasukan->links() }}
                </div>
            </div>

        </div>

        <div x-show="openAddModal || openEditModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 transition-opacity" style="display: none;"></div>

        <div x-show="openAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-[#002171]">Pencatatan Pemasukan Eksternal</h3>
                    <button @click="openAddModal = false" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <form action="{{ route('admin.pemasukan.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Sumber</label>
                        <select name="kategori" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                            <option value="">Pilih Kategori</option>
                            <option value="Donasi">Donasi / CSR</option>
                            <option value="Hadiah Lomba">Hadiah Lomba</option>
                            <option value="Dana Kabupaten">Dana Kabupaten / Desa</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" required placeholder="Contoh: 1500000" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Keterangan Detail</label>
                        <textarea name="deskripsi" required rows="2" placeholder="Contoh: Dana bantuan dari Bupati" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50"></textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Unggah Bukti (Struk/Kwitansi) <span class="text-red-500">*</span></label>
                        <input type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200 cursor-pointer">
                        <p class="text-[10px] text-gray-500 mt-1.5 font-medium">Format: JPG, PNG, atau PDF. Ukuran maksimal: 2 MB.</p>
                    </div>
                    
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-4">
                        <button type="button" @click="openAddModal = false" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium text-sm transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#1e3a8a] text-white rounded-lg hover:bg-blue-900 font-bold text-sm transition shadow-sm">Simpan Pemasukan</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-indigo-700">Edit Data Pemasukan</h3>
                    <button @click="openEditModal = false" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <form :action="'{{ url('admin/pemasukan') }}/' + currentData.id" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                    @csrf
                    @method('PUT') 
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Sumber</label>
                        <select name="kategori" x-model="currentData.kategori" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                            <option value="Donasi">Donasi / CSR</option>
                            <option value="Hadiah Lomba">Hadiah Lomba</option>
                            <option value="Dana Kabupaten">Dana Kabupaten / Desa</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" x-model="currentData.tanggal" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Nominal (Rp)</label>
                        <input type="number" name="nominal" x-model="currentData.nominal" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Keterangan Detail</label>
                        <textarea name="deskripsi" x-model="currentData.deskripsi" required rows="2" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Ganti Bukti File <span class="text-gray-400 font-normal text-xs">(Opsional)</span></label>
                        
                        <div x-show="currentData.bukti_file" class="mb-2">
                            <span class="text-xs text-gray-500">File saat ini terlampir. Upload baru untuk menimpa.</span>
                        </div>

                        <input type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 cursor-pointer">
                    </div>
                    
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-4">
                        <button type="button" @click="openEditModal = false" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium text-sm transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-bold text-sm transition shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</x-app-layout>