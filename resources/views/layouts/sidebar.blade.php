<aside class="w-64 bg-[#002171] text-white flex-shrink-0 hidden md:flex flex-col shadow-xl transition-all duration-300">
    <div class="flex items-center justify-center h-20 border-b border-white/10">
        <svg class="w-8 h-8 mr-2 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
        <span class="text-white text-xl font-bold ml-2">
             @if(Auth::user()->role === 'admin')
                TPQ Admin
            @else
                Portal Wali
            @endif
        </span>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        @if(Auth::user()->role === 'admin')

            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <span>Rekam SPP</span>
            </a>

            <a href="{{ route('admin.siswa') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.siswa') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.siswa') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span>Data Siswa</span>
            </a>

            <a href="{{ route('admin.siswa.halaman-arsip') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.siswa.halaman-arsip') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.siswa.halaman-arsip') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                <span>Arsip Siswa</span>
            </a>

            <a href="{{ route('admin.pemasukan') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.pemasukan*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pemasukan*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                <span>Pemasukan</span>
            </a>

            <a href="{{ route('admin.pengeluaran') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.pengeluaran*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengeluaran*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Pengeluaran</span>
            </a>

            <a href="{{ route('admin.gaji') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.gaji*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.gaji*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span>Gaji Guru</span>
            </a>

            <a href="{{ route('admin.laporan') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('admin.laporan*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.laporan*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Laporan Kas</span>
            </a>

        @else

            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                <span>Tagihan SPP Anak</span>
            </a>

            <a href="{{ route('ortu.rekap') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('ortu.rekap*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('ortu.rekap*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span>Rekap Pembayaran</span>
            </a>

            <a href="{{ route('ortu.password.edit') }}" class="flex items-center px-4 py-3 rounded-lg transition group {{ request()->routeIs('ortu.password.*') ? 'bg-white/20 text-white font-bold shadow-sm' : 'text-gray-300 hover:bg-white/5 hover:text-white font-medium' }}">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('ortu.password.*') ? 'text-white' : 'text-gray-400 group-hover:text-blue-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg>
                <span>Ganti Password</span>
            </a>

        @endif
    </nav>

    <div class="p-4 border-t border-blue-800/50">
        <form method="POST" action="{{ Auth::user()->role === 'admin' ? route('admin.logout') : route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-2 text-gray-300 hover:bg-red-600 hover:text-white rounded-lg transition group">
                <svg class="w-5 h-5 mr-3 text-gray-400 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                <span class="font-medium">Logout</span>
            </button>
        </form>
    </div>
</aside>