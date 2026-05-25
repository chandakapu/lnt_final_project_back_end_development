@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Hero Banner -->
    <div class="relative rounded-3xl bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-800 p-8 md:p-12 text-white overflow-hidden shadow-lg border border-indigo-950">
        <!-- Floating abstract shapes -->
        <div class="absolute right-0 top-0 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
        <div class="absolute right-12 bottom-0 w-48 h-48 bg-purple-500/10 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-xl z-10">
            <span class="bg-indigo-500 text-white font-bold text-[10px] uppercase tracking-widest px-3 py-1 rounded-full">PT Londo Bell</span>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight mt-4 leading-tight">Temukan Produk Premium Favorit Anda</h1>
            <p class="mt-3 text-slate-300 text-sm font-semibold leading-relaxed">Selamat datang di e-shop resmi kami. Jelajahi katalog lengkap produk berkualitas tinggi dengan jaminan keaslian dan pelayanan terbaik.</p>
        </div>
    </div>

    <!-- Toolbar: Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <!-- Categories filter -->
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <a 
                href="{{ route('katalog.index') }}" 
                class="px-4 py-2 rounded-xl text-xs font-bold transition-all border {{ !request('category_id') ? 'bg-indigo-650 text-white border-indigo-650' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900' }}"
            >
                Semua
            </a>
            @foreach($categories as $category)
                <a 
                    href="{{ route('katalog.index', ['category_id' => $category->id, 'search' => request('search')]) }}" 
                    class="px-4 py-2 rounded-xl text-xs font-bold transition-all border {{ request('category_id') == $category->id ? 'bg-indigo-650 text-white border-indigo-650' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100 hover:text-slate-900' }}"
                >
                    {{ $category->nama_kategori }}
                </a>
            @endforeach
        </div>

        <!-- Search Bar -->
        <div class="w-full md:w-72">
            <form action="{{ route('katalog.index') }}" method="GET" class="relative">
                @if(request('category_id'))
                    <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                @endif
                <div class="relative">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari barang..."
                        class="w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 py-2.5 text-xs font-semibold text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Product Grid -->
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-16 text-center text-slate-400 font-semibold">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            <span>Tidak ada barang yang ditemukan.</span>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <x-ui.product-card :product="$product" />
            @endforeach
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm">
                {{ $products->links() }}
            </div>
        @endif
    @endif

</div>
@endsection
