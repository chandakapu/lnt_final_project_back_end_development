@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-2.5">
        <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Belanja Anda</h1>
    </div>

    @if(empty($cartItems))
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-16 text-center text-slate-400 font-semibold flex flex-col items-center">
            <div class="w-16 h-16 bg-slate-50 text-slate-450 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <h3 class="text-base font-bold text-slate-700 mb-1">Keranjang Kosong</h3>
            <p class="text-xs text-slate-400 max-w-xs mb-6">Belum ada barang di keranjang belanja Anda. Jelajahi katalog dan temukan produk terbaik.</p>
            <a href="{{ route('katalog.index') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-md transition-all">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Cart Items Table -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-450 text-xs font-bold uppercase tracking-wider">
                                <th class="px-6 py-4">Barang</th>
                                <th class="px-6 py-4">Harga</th>
                                <th class="px-6 py-4">Kuantitas</th>
                                <th class="px-6 py-4">Subtotal</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                                <tr class="border-b border-slate-50 hover:bg-slate-50/50 text-sm font-semibold text-slate-700">
                                    <!-- Product Info -->
                                    <td class="px-6 py-5 flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-slate-50 rounded-lg border border-slate-100 overflow-hidden flex items-center justify-center flex-shrink-0">
                                            @if($item->product->foto_barang)
                                                <img src="{{ asset('storage/' . $item->product->foto_barang) }}" alt="{{ $item->product->nama_barang }}" class="w-full h-full object-cover">
                                            @else
                                                <svg class="w-6 h-6 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-bold text-slate-900 leading-tight">{{ $item->product->nama_barang }}</h4>
                                            <span class="text-[10px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full mt-1.5 inline-block">{{ $item->product->category->nama_kategori }}</span>
                                        </div>
                                    </td>
                                    
                                    <!-- Price -->
                                    <td class="px-6 py-5 font-mono text-slate-600">{{ $item->product->harga_formatted }}</td>
                                    
                                    <!-- Quantity Input -->
                                    <td class="px-6 py-5">
                                        <form action="{{ route('cart.update', $item->product) }}" method="POST" class="flex items-center space-x-1.5">
                                            @csrf
                                            @method('PATCH')
                                            <input 
                                                type="number" 
                                                name="quantity" 
                                                value="{{ $item->quantity }}" 
                                                min="1" 
                                                max="{{ $item->product->jumlah_barang }}" 
                                                class="w-16 rounded-xl border border-slate-200 bg-white px-2 py-1.5 text-center text-sm font-semibold font-mono focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                                            >
                                            <button 
                                                type="submit" 
                                                class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 px-2.5 py-2 rounded-xl text-xs font-bold transition-all"
                                                title="Perbarui kuantitas"
                                            >
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                    
                                    <!-- Subtotal -->
                                    <td class="px-6 py-5 font-mono text-indigo-600">Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    
                                    <!-- Actions -->
                                    <td class="px-6 py-5 text-right">
                                        <form action="{{ route('cart.remove', $item->product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-500 hover:text-rose-700 hover:scale-105 active:scale-95 transition-all p-1">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Cart Summary & Checkout -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
                <h3 class="text-lg font-bold text-slate-900 border-b border-slate-50 pb-3">Ringkasan Pesanan</h3>
                
                <div class="flex justify-between items-center text-sm font-semibold text-slate-500">
                    <span>Total Barang</span>
                    <span class="text-slate-700">{{ array_sum(session()->get('cart', [])) }} unit</span>
                </div>

                <div class="flex justify-between items-center text-base font-bold text-slate-900 border-t border-slate-50 pt-4">
                    <span>Total Harga</span>
                    <span class="font-mono text-indigo-600 text-lg">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <div class="pt-4 space-y-2">
                    <a 
                        href="{{ route('invoices.create') }}" 
                        class="w-full bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold py-3 px-4 rounded-xl text-sm shadow-md transition-all flex items-center justify-center space-x-2"
                    >
                        <span>Buat Faktur Belanja</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </a>
                    
                    <a 
                        href="{{ route('katalog.index') }}" 
                        class="w-full text-slate-500 hover:text-slate-800 font-semibold py-2.5 rounded-xl text-xs transition-all text-center block"
                    >
                        Lanjutkan Belanja
                    </a>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
