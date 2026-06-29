<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4">
            <svg class="h-8 w-8 text-[#002171]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
        </div>
        <h2 class="text-2xl font-bold text-[#002171]">Portal Administrator</h2>
        <p class="text-sm text-gray-500 mt-1">Sistem Informasi Keuangan TPQ Nurul Iman</p>
    </div>

    {{-- Tampilkan pesan error role --}}
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-700 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Form POST ke route admin.login.store --}}
    <form method="POST" action="{{ route('admin.login.store') }}">
        @csrf

        <div>
            <label for="email" class="block font-medium text-sm text-gray-700">Email Administrator</label>
            <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-[#002171] focus:ring-[#002171]" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">Kata Sandi</label>
            <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-[#002171] focus:ring-[#002171]" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#002171] shadow-sm focus:ring-[#002171]" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6">
            <button type="submit" class="w-full justify-center bg-[#002171] text-white px-4 py-2.5 rounded-lg shadow-sm hover:bg-blue-900 font-bold text-sm transition">
                Masuk ke Sistem Admin
            </button>
        </div>

        <div class="mt-4 text-center">
            <p class="text-xs text-gray-400">
                Bukan administrator? 
                <a href="{{ route('login') }}" class="text-green-600 hover:underline">Login sebagai Wali Santri</a>
            </p>
        </div>
    </form>
</x-guest-layout>
