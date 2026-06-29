<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
            <svg class="h-8 w-8 text-green-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-green-700">Portal Wali Santri</h2>
        <p class="text-sm text-gray-500 mt-1">Cek Tagihan SPP & Info TPQ Nurul Iman</p>
    </div>

    {{-- Tampilkan pesan error role --}}
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Form POST ke route login (orang tua) --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block font-medium text-sm text-gray-700">Email Wali Santri</label>
            <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-green-600 focus:ring-green-600" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Kata Sandi (Tanggal Lahir Anak)</label>
            <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-green-600 focus:ring-green-600" type="password" name="password" required autocomplete="current-password" placeholder="Contoh: 15082015" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-green-600 shadow-sm focus:ring-green-600" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="w-full justify-center bg-green-600 text-white px-4 py-2.5 rounded-lg shadow-sm hover:bg-green-700 font-bold text-sm transition">
                Masuk ke Portal
            </button>
        </div>

        <div class="mt-4 text-center">
            <p class="text-xs text-gray-400">
                Anda Administrator TPQ? 
                <a href="{{ route('admin.login') }}" class="text-[#002171] hover:underline">Login sebagai Admin</a>
            </p>
        </div>
    </form>
</x-guest-layout>
