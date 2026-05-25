<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Panel - PT Londo Bell</title>

    <!-- Scripts and CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 flex h-screen antialiased overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col justify-between z-20 shadow-xl border-r border-slate-950">
        <div>
            <!-- Sidebar Header -->
            <div class="h-16 flex items-center px-6 bg-slate-950/40 border-b border-slate-800/40">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2.5">
                    <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-extrabold shadow-md">
                        LB
                    </div>
                    <span class="text-base font-extrabold text-white tracking-wider">Londo Bell Admin</span>
                </a>
            </div>

            <!-- Sidebar Navigation -->
            <nav class="p-4 space-y-1.5">
                <a 
                    href="{{ route('admin.dashboard') }}" 
                    class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'hover:bg-slate-850 hover:text-white' }}"
                >
                    <svg class="w-5 h-5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" /></svg>
                    <span>Dashboard</span>
                </a>

                <a 
                    href="{{ route('admin.categories.index') }}" 
                    class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'hover:bg-slate-850 hover:text-white' }}"
                >
                    <svg class="w-5 h-5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    <span>Kategori Barang</span>
                </a>

                <a 
                    href="{{ route('admin.products.index') }}" 
                    class="flex items-center space-x-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/10' : 'hover:bg-slate-850 hover:text-white' }}"
                >
                    <svg class="w-5 h-5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    <span>Pendataan Barang</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Actions -->
        <div class="p-4 border-t border-slate-800/40 bg-slate-950/20">
            <a 
                href="{{ route('katalog.index') }}" 
                class="flex items-center space-x-3 px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-800 hover:text-white mb-2 transition-all"
            >
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                <span>Lihat E-Shop</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button 
                    type="submit" 
                    class="w-full flex items-center space-x-3 px-4 py-2 rounded-xl text-sm font-semibold text-rose-400 hover:bg-rose-950/30 hover:text-rose-300 transition-all"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Section -->
    <div class="flex-grow flex flex-col h-screen overflow-hidden">
        <!-- Header -->
        <header class="h-16 bg-white border-b border-slate-100 flex-shrink-0 flex items-center justify-between px-8">
            <h2 class="text-base font-bold text-slate-800">
                @yield('page_title', 'Admin Panel')
            </h2>

            <div class="flex items-center space-x-4">
                <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-full uppercase tracking-wider">
                    Role: {{ auth()->user()->role }}
                </span>
                <span class="text-sm font-bold text-slate-700">{{ auth()->user()->nama_lengkap }}</span>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-grow overflow-y-auto p-8">
            {{-- Flash Messages --}}
            @if(session('success'))
                <x-ui.alert type="success" :message="session('success')" />
            @endif
            @if(session('error'))
                <x-ui.alert type="danger" :message="session('error')" />
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
