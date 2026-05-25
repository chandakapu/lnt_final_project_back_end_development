@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Back Button -->
    <a href="{{ route('cart.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-slate-500 hover:text-slate-800 mb-2 transition-all">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Kembali ke Keranjang</span>
    </a>

    <h1 class="text-2xl font-extrabold text-slate-900">Konfirmasi Faktur Belanja</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <!-- Left: Address & Postal Code Form -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-50 pb-3">Informasi Pengiriman</h3>

            <form action="{{ route('invoices.store') }}" method="POST" id="checkout-form">
                @csrf

                <!-- Alamat Pengiriman -->
                <div class="mb-5">
                    <label for="alamat_pengiriman" class="block text-sm font-semibold text-slate-700 mb-1.5">Alamat Lengkap Pengiriman</label>
                    <textarea 
                        name="alamat_pengiriman" 
                        id="alamat_pengiriman" 
                        rows="3" 
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-950 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 leading-relaxed"
                        placeholder="Masukkan alamat lengkap rumah Anda..."
                        required
                        autofocus
                    >{{ old('alamat_pengiriman') }}</textarea>
                    <span class="text-[10px] text-slate-400 font-semibold block mt-1">Minimal 10 karakter, Maksimal 100 karakter</span>
                    @error('alamat_pengiriman')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Kode Pos -->
                <div class="mb-6">
                    <label for="kode_pos" class="block text-sm font-semibold text-slate-700 mb-1.5">Kode Pos</label>
                    <input 
                        type="text" 
                        name="kode_pos" 
                        id="kode_pos" 
                        value="{{ old('kode_pos') }}"
                        class="w-1/2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-950 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 font-mono"
                        placeholder="Contoh: 12345"
                        required
                    >
                    <span class="text-[10px] text-slate-400 font-semibold block mt-1">Harus berupa 5 digit angka</span>
                    @error('kode_pos')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </form>
        </div>

        <!-- Right: Order Summary & Action -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-6">
            <h3 class="text-base font-bold text-slate-900 border-b border-slate-50 pb-3">Ringkasan Barang</h3>

            <div class="divide-y divide-slate-50 max-h-60 overflow-y-auto pr-1">
                @foreach($cartItems as $item)
                    <div class="py-3 flex justify-between text-xs font-semibold">
                        <div class="max-w-[70%]">
                            <span class="text-slate-800 line-clamp-1">{{ $item->product->nama_barang }}</span>
                            <span class="text-slate-405 mt-0.5 block">x{{ $item->quantity }}</span>
                        </div>
                        <span class="font-mono text-slate-600 text-right">Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between items-center text-base font-bold text-slate-900 border-t border-slate-50 pt-4">
                <span>Total Bayar</span>
                <span class="font-mono text-indigo-650 text-lg">Rp. {{ number_format($total, 0, ',', '.') }}</span>
            </div>

            <div class="pt-4">
                <button 
                    type="submit" 
                    form="checkout-form"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-bold py-3 px-4 rounded-xl text-sm shadow-md transition-all flex items-center justify-center space-x-2"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>Simpan & Buat Invoice</span>
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
