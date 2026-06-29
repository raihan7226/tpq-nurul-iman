<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 border-b border-gray-200 pb-4">
                <div class="text-xs text-gray-500 font-bold tracking-wider mb-1 uppercase">Pengaturan Akun</div>
                <h1 class="text-3xl font-bold text-gray-900">Ganti Password</h1>
                <p class="text-gray-600 text-sm mt-1">Perbarui password Anda untuk menjaga keamanan akun Portal Wali Santri.</p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
                
                @if (session('status') === 'password-updated')
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span class="font-medium text-sm">Password Anda berhasil diperbarui!</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('ortu.password.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-bold text-gray-700 mb-1">Password Saat Ini</label>
                        <input id="current_password" name="current_password" type="password" class="w-full md:w-2/3 rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm" required autocomplete="current-password" placeholder="Masukkan password yang dipakai login saat ini">
                        @error('current_password')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Password Baru</label>
                        <input id="password" name="password" type="password" class="w-full md:w-2/3 rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="w-full md:w-2/3 rounded-lg border-gray-300 shadow-sm focus:border-[#002171] focus:ring-[#002171] text-sm" required autocomplete="new-password" placeholder="Ketik ulang password baru">
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-4 flex items-center gap-4 border-t border-gray-100 mt-8">
                        <button type="submit" class="bg-[#002171] text-white px-6 py-2.5 rounded-lg shadow-sm hover:bg-blue-900 font-bold text-sm transition flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Simpan Password Baru
                        </button>
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 font-semibold transition">Kembali ke Dashboard</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>