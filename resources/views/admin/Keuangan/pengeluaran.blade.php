<x-app-layout>
    <div x-data="{ openAddModal: false }" class="py-8 bg-gray-50 min-h-screen">
        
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

            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-6 space-y-4 md:space-y-0">
                <div>
                    <div class="text-sm text-gray-500 mb-1">Keuangan > <span class="text-[#002171] font-semibold">Pengeluaran</span></div>
                    <h1 class="text-2xl font-bold text-[#002171]">Daftar Pengeluaran</h1>
                    <p class="text-gray-600 text-sm mt-1">Kelola transaksi pengeluaran operasional. Pengeluaran bersifat final (tidak dapat diedit).</p>
                </div>
                <button @click="openAddModal = true" class="bg-[#002171] text-white px-5 py-2.5 rounded-lg shadow-md hover:bg-blue-900 font-bold text-sm transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Pengeluaran Baru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Total {{ $namaBulan }}</h3>
                    <h2 class="text-2xl font-extrabold text-[#002171]">Rp {{ number_format($totalBulanIni, 0, ',', '.') }}</h2>
                    <p class="text-xs text-red-500 mt-2 flex items-center font-medium">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path></svg>
                        Pengeluaran Berjalan
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">ATK ({{ $namaBulan }})</h3>
                    <h2 class="text-2xl font-bold text-gray-800">Rp {{ number_format($atkTotal, 0, ',', '.') }}</h2>
                    <p class="text-xs text-gray-500 mt-2">{{ $atkCount }} Transaksi</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kegiatan ({{ $namaBulan }})</h3>
                    <h2 class="text-2xl font-bold text-gray-800">Rp {{ number_format($kegiatanTotal, 0, ',', '.') }}</h2>
                    <p class="text-xs text-gray-500 mt-2">{{ $kegiatanCount }} Agenda</p>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 relative overflow-hidden">
                    <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Sisa Saldo Kas</h3>
                    <h2 class="text-2xl font-extrabold {{ $warnaAnggaran }}">Rp {{ number_format($saldoKas, 0, ',', '.') }}</h2>
                    <div class="mt-3 flex items-center">
                        <span class="px-3 py-1 text-[10px] font-bold uppercase rounded-full {{ $bgAnggaran }} {{ $warnaAnggaran }}">
                            Status: {{ $statusAnggaran }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center bg-white space-y-3 md:space-y-0">
                    
                    <form action="{{ route('admin.pengeluaran') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                        <select name="kategori" onchange="this.form.submit()" class="border-gray-300 rounded-md text-sm text-gray-600 bg-gray-50 focus:ring-[#002171]">
                            <option value="Semua Kategori" {{ request('kategori') == 'Semua Kategori' ? 'selected' : '' }}>Semua Kategori</option>
                            <option value="ATK" {{ request('kategori') == 'ATK' ? 'selected' : '' }}>ATK</option>
                            <option value="Kegiatan" {{ request('kategori') == 'Kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                            <option value="Operasional" {{ request('kategori') == 'Operasional' ? 'selected' : '' }}>Operasional</option>
                            <option value="Gaji Guru" {{ request('kategori') == 'Gaji Guru' ? 'selected' : '' }}>Gaji Guru</option>
                            <option value="Lain-lain" {{ request('kategori') == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
                        </select>

                        <select name="bulan" onchange="this.form.submit()" class="border-gray-300 rounded-md text-sm text-gray-600 bg-gray-50 focus:ring-[#002171]">
                            @php
                                $months = ['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'];
                            @endphp
                            @foreach($months as $num => $name)
                                <option value="{{ $num }}" {{ $bulanAktif == $num ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>

                        <select name="tahun" onchange="this.form.submit()" class="border-gray-300 rounded-md text-sm text-gray-600 bg-gray-50 focus:ring-[#002171]">
                            @for($i = date('Y') - 1; $i <= date('Y') + 1; $i++)
                                <option value="{{ $i }}" {{ $tahunAktif == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </form>

                    <div class="flex space-x-2 w-full md:w-auto">
                        <a href="{{ route('admin.pengeluaran.pdf', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif, 'kategori' => request('kategori')]) }}" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:bg-gray-50 font-bold text-sm transition flex items-center justify-center flex-1 md:flex-none">
                            <svg class="w-4 h-4 mr-2 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            PDF
                        </a>
                        <a href="{{ route('admin.pengeluaran.excel', ['bulan' => $bulanAktif, 'tahun' => $tahunAktif, 'kategori' => request('kategori')]) }}" class="bg-[#107c41] border border-[#107c41] text-white px-4 py-2 rounded-lg shadow-sm hover:bg-green-800 font-bold text-sm transition flex items-center justify-center flex-1 md:flex-none">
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
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Deskripsi Pengeluaran</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kategori</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jumlah</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Bukti</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            @forelse ($pengeluaran as $index => $item)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $pengeluaran->firstItem() + $index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-800 font-medium">
                                        {{ $item->deskripsi }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($item->kategori == 'ATK')
                                            <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full bg-blue-100 text-blue-600">ATK</span>
                                        @elseif(in_array($item->kategori, ['Kegiatan', 'Lomba']))
                                            <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full bg-indigo-100 text-indigo-600">Kegiatan</span>
                                        @elseif($item->kategori == 'Gaji Guru')
                                            <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">Gaji Guru</span>
                                        @else
                                            <span class="px-3 py-1 inline-flex text-xs font-bold rounded-full bg-gray-100 text-gray-600">{{ $item->kategori }}</span>
                                        @endif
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
                                        @if($item->kategori == 'Gaji Guru')
                                            <span class="text-gray-400 text-xs italic mt-2">Auto-Sync Gaji</span>
                                        @else
                                            <form action="{{ route('admin.pengeluaran.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Peringatan: Apakah Anda yakin ingin menghapus catatan pengeluaran ini? File bukti juga akan ikut terhapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Void / Hapus Data">
                                                    <svg class="w-5 h-5 mt-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada transaksi pengeluaran yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4 border-t border-gray-100">
                    {{ $pengeluaran->links() }}
                </div>
            </div>
        </div>

        <div x-show="openAddModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 transition-opacity" style="display: none;"></div>

        <div x-show="openAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-[#002171]">Tambah Pengeluaran Baru</h3>
                    <button @click="openAddModal = false" class="text-gray-400 hover:text-gray-600"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                </div>
                
                <form action="{{ route('admin.pengeluaran.store') }}" method="POST" enctype="multipart/form-data" class="px-6 py-5 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kategori Pengeluaran</label>
                        <select name="kategori" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50">
                            <option value="">Pilih Kategori</option>
                            <option value="ATK">Alat Tulis Kantor (ATK)</option>
                            <option value="Kegiatan">Kegiatan & Lomba</option>
                            <option value="Operasional">Operasional (Listrik, Internet, dll)</option>
                            <option value="Lain-lain">Lain-lain</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Tanggal Transaksi</label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Total Biaya (Rp)</label>
                        <input type="number" name="nominal" required placeholder="Contoh: 250000" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Deskripsi & Vendor</label>
                        <textarea name="deskripsi" required rows="2" placeholder="Contoh: Pembelian Kertas A4 & Tinta Printer (Vendor: Toko Sinar Jaya)" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm bg-gray-50"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Unggah Bukti (Nota/Struk) <span class="text-red-500">*</span></label>
                        <input type="file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" required class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm bg-gray-50 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-bold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200 cursor-pointer">
                        <p class="text-[10px] text-gray-500 mt-1.5 font-medium">Format: JPG, PNG, atau PDF. Ukuran maksimal: 2 MB.</p>
                    </div>
                    
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-4">
                        <button type="button" @click="openAddModal = false" class="px-5 py-2.5 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium text-sm transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 bg-[#002171] text-white rounded-lg hover:bg-blue-900 font-bold text-sm transition shadow-sm">Simpan Pengeluaran</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>