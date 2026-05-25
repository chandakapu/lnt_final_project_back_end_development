@extends('layouts.admin')

@section('page_title', 'Daftar Barang Penjualan')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Manajemen Pendataan Barang</h3>
        <a 
            href="{{ route('admin.products.create') }}" 
            class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center space-x-2"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
            <span>Tambah Barang</span>
        </a>
    </div>

    <!-- Filter Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div>
                <label for="search" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Cari Barang</label>
                <input 
                    type="text" 
                    name="search" 
                    id="search" 
                    value="{{ request('search') }}"
                    placeholder="Nama barang..."
                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                >
            </div>

            <!-- Category Filter -->
            <div>
                <label for="category_id" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Kategori</label>
                <select 
                    name="category_id" 
                    id="category_id"
                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                >
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Stock Status -->
            <div>
                <label for="stock_status" class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1.5">Status Stok</label>
                <select 
                    name="stock_status" 
                    id="stock_status"
                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                >
                    <option value="">Semua Status</option>
                    <option value="out_of_stock" {{ request('stock_status') === 'out_of_stock' ? 'selected' : '' }}>Stok Habis (0)</option>
                    <option value="low_stock" {{ request('stock_status') === 'low_stock' ? 'selected' : '' }}>Stok Menipis (1-5)</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end space-x-2">
                <button 
                    type="submit"
                    class="flex-1 bg-slate-900 hover:bg-slate-800 text-white font-bold py-2 rounded-xl text-sm transition-all"
                >
                    Filter
                </button>
                <a 
                    href="{{ route('admin.products.index') }}"
                    class="bg-slate-100 hover:bg-slate-250 text-slate-700 font-bold py-2 px-4 rounded-xl text-sm transition-all text-center"
                >
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Product Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($products->isEmpty())
            <div class="text-center py-16 text-slate-400 font-semibold">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-350" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                <span>Belum ada barang terdaftar.</span>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-450 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Foto</th>
                            <th class="px-6 py-4">Nama Barang</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Jumlah Stok</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 text-sm font-semibold text-slate-700">
                                <td class="px-6 py-3">
                                    <div class="w-12 h-12 bg-slate-50 rounded-lg border border-slate-100 overflow-hidden flex items-center justify-center">
                                        @if($product->foto_barang)
                                            <img src="{{ asset('storage/' . $product->foto_barang) }}" alt="{{ $product->nama_barang }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-slate-900">{{ $product->nama_barang }}</td>
                                <td class="px-6 py-3">
                                    <span class="text-xs bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full font-bold">
                                        {{ $product->category->nama_kategori }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 font-mono text-indigo-600">{{ $product->harga_formatted }}</td>
                                <td class="px-6 py-3">
                                    @if($product->jumlah_barang == 0)
                                        <span class="text-rose-600 font-extrabold bg-rose-50 px-2.5 py-1 rounded-full text-xs">Habis</span>
                                    @elseif($product->jumlah_barang <= 5)
                                        <span class="text-amber-600 font-extrabold bg-amber-50 px-2.5 py-1 rounded-full text-xs">Sisa {{ $product->jumlah_barang }}</span>
                                    @else
                                        <span class="text-slate-700 font-bold bg-slate-50 px-2.5 py-1 rounded-full text-xs">{{ $product->jumlah_barang }} unit</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3 text-right flex items-center justify-end space-x-2 h-16">
                                    <a 
                                        href="{{ route('admin.products.edit', $product) }}" 
                                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs"
                                    >
                                        Edit
                                    </a>
                                    
                                    <form 
                                        action="{{ route('admin.products.destroy', $product) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg text-xs"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
