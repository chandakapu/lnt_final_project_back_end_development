<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-slate-900">Selamat Datang Kembali</h2>
        <p class="mt-2 text-sm text-slate-500">Masuk untuk melanjutkan transaksi di Londo Bell E-Shop.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@gmail.com atau user@gmail.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-slate-350 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-xs font-semibold text-slate-500">Ingat Saya</span>
            </label>
        </div>

        <div class="flex flex-col space-y-3 mt-6">
            <x-primary-button class="w-full justify-center py-2.5 bg-indigo-600 hover:bg-indigo-500 font-bold rounded-xl shadow-md text-sm">
                Masuk ke Akun
            </x-primary-button>
            
            <div class="text-center mt-2">
                <a class="underline text-xs text-slate-500 hover:text-indigo-600 font-semibold" href="{{ route('register') }}">
                    Belum punya akun? Daftar disini
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
