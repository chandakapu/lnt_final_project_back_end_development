<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-extrabold text-slate-900">Pendaftaran Akun</h2>
        <p class="mt-2 text-sm text-slate-500">Mulai belanja produk premium PT Londo Bell sekarang.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nama Lengkap -->
        <div>
            <x-input-label for="nama_lengkap" value="Nama Lengkap" />
            <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" :value="old('nama_lengkap')" required autofocus placeholder="Contoh: Budi Santoso" />
            <span class="text-[10px] text-slate-400 font-semibold block mt-1">Minimal 3 huruf, Maksimal 40 huruf</span>
            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" value="Email Address" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required placeholder="Contoh: budi@gmail.com" />
            <span class="text-[10px] text-slate-400 font-semibold block mt-1">Harus menggunakan domain @gmail.com</span>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Nomor Handphone -->
        <div class="mt-4">
            <x-input-label for="nomor_hp" value="Nomor Handphone" />
            <x-text-input id="nomor_hp" class="block mt-1 w-full" type="text" name="nomor_hp" :value="old('nomor_hp')" required placeholder="Contoh: 081234567890" />
            <span class="text-[10px] text-slate-400 font-semibold block mt-1">Harus diawali dengan angka 08</span>
            <x-input-error :messages="$errors->get('nomor_hp')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required placeholder="••••••••" />
            <span class="text-[10px] text-slate-400 font-semibold block mt-1">Minimal 6 karakter, Maksimal 12 karakter</span>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col space-y-3 mt-6">
            <x-primary-button class="w-full justify-center py-2.5 bg-indigo-600 hover:bg-indigo-500 font-bold rounded-xl shadow-md text-sm">
                Daftar Akun
            </x-primary-button>
            
            <div class="text-center mt-2">
                <a class="underline text-xs text-slate-500 hover:text-indigo-600 font-semibold" href="{{ route('login') }}">
                    Sudah punya akun? Masuk disini
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
