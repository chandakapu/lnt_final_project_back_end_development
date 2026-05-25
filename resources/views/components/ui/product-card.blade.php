@props([
    'product'
])

@php
    $isOutOfStock = $product->jumlah_barang <= 0;
@endphp

<div class="group bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col h-full transition-all duration-300 hover:shadow-md hover:-translate-y-1">
    {{-- Product Image Section --}}
    <div class="relative aspect-square w-full bg-slate-50 overflow-hidden flex items-center justify-center">
        @if($product->foto_barang)
            <img 
                src="{{ asset('storage/' . $product->foto_barang) }}" 
                alt="{{ $product->nama_barang }}" 
                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
            >
        @else
            {{-- Modern placeholder --}}
            <div class="flex flex-col items-center justify-center text-slate-300 p-4">
                <svg class="w-16 h-16 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-xs font-semibold">Tidak ada foto</span>
            </div>
        @endif

        {{-- Out of stock overlay --}}
        @if($isOutOfStock)
            <div class="absolute inset-0 bg-white/70 backdrop-blur-[1px] flex items-center justify-center p-4">
                <span class="bg-rose-500 text-white font-bold text-xs px-3 py-1.5 rounded-full shadow-sm tracking-wider uppercase">Habis</span>
            </div>
        @endif

        {{-- Category Badge --}}
        <div class="absolute top-3 left-3 z-10">
            <span class="bg-slate-900/80 backdrop-blur-md text-white font-semibold text-[10px] px-2.5 py-1 rounded-full uppercase tracking-wider">
                {{ $product->category->nama_kategori }}
            </span>
        </div>
    </div>

    {{-- Product Body --}}
    <div class="p-5 flex flex-col flex-grow">
        {{-- Product Name --}}
        <h4 class="text-sm font-bold text-slate-950 line-clamp-2 min-h-[2.5rem] mb-1">
            {{ $product->nama_barang }}
        </h4>

        {{-- Stock Info --}}
        <div class="flex items-center space-x-1.5 mb-4 text-xs">
            <span class="font-medium text-slate-500">Stok:</span>
            @if($isOutOfStock)
                <span class="font-bold text-rose-600">Habis</span>
            @elseif($product->jumlah_barang <= 5)
                <span class="font-bold text-amber-600">Sisa {{ $product->jumlah_barang }}</span>
            @else
                <span class="font-bold text-slate-700">{{ $product->jumlah_barang }}</span>
            @endif
        </div>

        {{-- Price & Button --}}
        <div class="mt-auto pt-4 border-t border-slate-50 flex items-center justify-between">
            <span class="font-mono text-base font-extrabold text-indigo-600">
                {{ $product->harga_formatted }}
            </span>
            
            <form action="{{ route('cart.add', $product) }}" method="POST">
                @csrf
                <button 
                    type="submit" 
                    {{ $isOutOfStock ? 'disabled' : '' }} 
                    class="rounded-xl px-3 py-2 flex items-center justify-center transition-all duration-300 {{ $isOutOfStock ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'bg-amber-500 text-slate-950 font-bold hover:bg-amber-400 hover:scale-105 active:scale-95 shadow-sm' }}"
                    title="{{ $isOutOfStock ? 'Barang habis' : 'Masukkan ke keranjang' }}"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
