<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Londo Bell') }} - E-Shop</title>

    <!-- Scripts and CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 flex flex-col min-h-screen antialiased">
    @php
        $cart = session()->get('cart', []);
        $cartCount = array_sum($cart);
    @endphp

    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100 no-print">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left Nav Links -->
                <div class="flex items-center space-x-8">
                    <a href="{{ route('katalog.index') }}" class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-extrabold shadow-md shadow-indigo-200">
                            LB
                        </div>
                        <span class="text-lg font-extrabold tracking-tight bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">Londo Bell</span>
                    </a>

                    <nav class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('katalog.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('katalog.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Katalog Barang
                        </a>
                        <a href="{{ route('invoices.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('invoices.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            Riwayat Faktur
                        </a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold text-rose-600 hover:bg-rose-50 transition-all">
                                Admin Panel
                            </a>
                        @endif
                    </nav>
                </div>

                <!-- Right Nav Links -->
                <div class="flex items-center space-x-4">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl border border-slate-100 bg-slate-50/50 hover:bg-slate-100 hover:scale-105 active:scale-95 text-slate-600 hover:text-slate-900 transition-all duration-300">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        @if($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 bg-rose-500 text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full ring-2 ring-white animate-pulse">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Menu (Breeze replacement dropdown) -->
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex items-center space-x-2.5 p-1.5 pr-3 rounded-xl border border-slate-100 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition-all">
                            <div class="w-8 h-8 bg-indigo-100 text-indigo-700 rounded-lg flex items-center justify-center font-bold">
                                {{ substr(auth()->user()->nama_lengkap, 0, 2) }}
                            </div>
                            <span class="hidden md:inline">{{ auth()->user()->nama_lengkap }}</span>
                            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>

                        <div x-show="open" x-transition class="absolute right-0 mt-2 w-48 bg-white border border-slate-100 rounded-xl shadow-lg py-1 overflow-hidden" style="display: none;">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 font-medium">Profil Saya</a>
                            <hr class="border-slate-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm text-rose-600 hover:bg-rose-50 font-semibold">
                                    Keluar (Logout)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Mobile Nav Bar (bottom stick for catalog/invoices) -->
    <div class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-100 py-2 px-6 flex justify-around items-center z-50 no-print shadow-lg">
        <a href="{{ route('katalog.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('katalog.*') ? 'text-indigo-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            <span class="text-[10px] font-bold">Katalog</span>
        </a>
        <a href="{{ route('cart.index') }}" class="relative flex flex-col items-center space-y-1 {{ request()->routeIs('cart.*') ? 'text-indigo-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            @if($cartCount > 0)
                <span class="absolute -top-1 right-2 bg-rose-500 text-white text-[8px] font-bold w-4 h-4 flex items-center justify-center rounded-full">
                    {{ $cartCount }}
                </span>
            @endif
            <span class="text-[10px] font-bold">Keranjang</span>
        </a>
        <a href="{{ route('invoices.index') }}" class="flex flex-col items-center space-y-1 {{ request()->routeIs('invoices.*') ? 'text-indigo-600' : 'text-slate-400' }}">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <span class="text-[10px] font-bold">Faktur</span>
        </a>
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 mb-16 md:mb-0">
        {{-- Flash Messages --}}
        @if(session('success'))
            <x-ui.alert type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-ui.alert type="danger" :message="session('error')" />
        @endif

        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-6 mt-auto no-print text-center text-xs font-semibold text-slate-400">
        <div class="max-w-7xl mx-auto px-4">
            &copy; {{ date('Y') }} PT Londo Bell. Semua Hak Dilindungi.
        </div>
    </footer>
</body>
</html>
