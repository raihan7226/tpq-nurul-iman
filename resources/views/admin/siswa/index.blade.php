<x-app-layout>
    <div x-data="{ 
        openAddModal: false, 
        openEditModal: false,
        currentStudent: { id: '', nis: '', nama: '', nama_ortu: '', email_ortu: '', tanggal_lahir: '', guru_tpq: '' },
        setEditData(siswa) {
            this.currentStudent = {
                id: siswa.id,
                nis: siswa.nis,
                nama: siswa.nama,
                nama_ortu: siswa.user ? siswa.user.name : '', 
                email_ortu: siswa.user ? siswa.user.email : '',
                tanggal_lahir: siswa.tanggal_lahir,
                guru_tpq: siswa.guru_tpq
            };
            this.openEditModal = true;
        }
    }" class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                    <span class="block sm:inline font-medium">{{ session('success') }}</span>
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

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 space-y-4 md:space-y-0">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Manajemen Data Siswa</h1>
                    <p class="text-gray-600 text-sm mt-1">Kelola data siswa, informasi orang tua, dan guru pendamping.</p>
                </div>

                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3 w-full md:w-auto">
                    <form action="{{ route('admin.siswa') }}" method="GET" class="relative w-full sm:w-64">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama, ID, atau Guru..." 
                            class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#002171] focus:border-transparent shadow-sm text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>

                    <button @click="openAddModal = true" class="bg-[#002171] text-white px-4 py-2 rounded-lg shadow-sm flex items-center hover:bg-blue-900 font-medium transition justify-center whitespace-nowrap">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Siswa
                    </button>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID Siswa (NIS)</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Orang Tua</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Email Orang Tua</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Tanggal Lahir</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Guru TPQ</th>
                                <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($students as $index => $siswa)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $students->firstItem() + $index }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#002171]">{{ $siswa->nis }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $siswa->nama }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-700">{{ $siswa->user->name ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $siswa->user->email ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d M Y') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $siswa->guru_tpq }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-3">
                                        <button @click="setEditData({{ json_encode($siswa) }})" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</button>
                                        
                                        <form action="{{ route('admin.siswa.reset-password', $siswa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin mereset password akun ini kembali ke tanggal lahir siswa (DDMMYYYY)?');">
                                            @csrf
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-900 font-semibold bg-transparent border-none p-0 cursor-pointer" title="Kembalikan password ke default">Reset Pass</button>
                                        </form>

                                        <form action="{{ route('admin.siswa.arsip', $siswa->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin memindahkan siswa ini ke Arsip? Data bisa dikembalikan nanti.');">
                                            @csrf
                                            <button type="submit" class="text-orange-600 hover:text-orange-900 font-semibold bg-transparent border-none p-0 cursor-pointer">Arsipkan</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500 text-sm">Tidak ada data siswa yang ditemukan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="mt-4">{{ $students->links() }}</div>
        </div>

        <div x-show="openAddModal || openEditModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 z-40 transition-opacity" x-transition.opacity style="display: none;"></div>

        <div x-show="openAddModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-[#002171]">Tambah Data Siswa</h3>
                    <button @click="openAddModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form action="{{ route('admin.siswa.store') }}" method="POST" class="px-6 py-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">ID Siswa (NIS) - *Hanya Angka</label>
                        <input type="text" name="nis" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Orang Tua / Wali</label>
                        <input type="text" name="nama_ortu" required placeholder="Contoh: Budi Santoso" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Orang Tua</label>
                        <input type="email" name="email_ortu" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Guru TPQ (Pendamping)</label>
                        <input type="text" name="guru_tpq" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="openAddModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm font-medium">Batal</button>
                        <button type="submit" style="background-color: #002171" class="px-4 py-2 text-white rounded-lg hover:opacity-90 text-sm font-medium shadow-sm">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="openEditModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4" x-transition>
            <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-auto overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-indigo-900">Edit Data Siswa</h3>
                    <button @click="openEditModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form :action="'{{ url('admin/siswa') }}/' + currentStudent.id" method="POST" class="px-6 py-4 space-y-4">
                    @csrf
                    @method('PUT') 
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">ID Siswa (NIS) - *Hanya Angka</label>
                        <input type="text" name="nis" x-model="currentStudent.nis" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap Siswa</label>
                        <input type="text" name="nama" x-model="currentStudent.nama" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Orang Tua / Wali</label>
                        <input type="text" name="nama_ortu" x-model="currentStudent.nama_ortu" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Email Orang Tua</label>
                        <input type="email" name="email_ortu" x-model="currentStudent.email_ortu" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" x-model="currentStudent.tanggal_lahir" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Guru TPQ (Pendamping)</label>
                        <input type="text" name="guru_tpq" x-model="currentStudent.guru_tpq" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                    </div>
                    <div class="pt-4 flex justify-end space-x-3 border-t border-gray-100 mt-6">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 text-sm font-medium">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>