@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Top actions (Hidden in print) -->
    <div class="flex justify-between items-center no-print">
        <a href="{{ route('invoices.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-slate-500 hover:text-slate-800 transition-all">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            <span>Daftar Faktur</span>
        </a>

        <button 
            onclick="window.print()" 
            class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center space-x-2"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" /></svg>
            <span>Cetak Faktur</span>
        </button>
    </div>

    <!-- Printable Invoice Container -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8 print-container">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center pb-6 border-b border-slate-100 mb-6 gap-4">
            <div>
                <span class="text-xs font-bold text-indigo-600 uppercase tracking-widest">Faktur Penjualan</span>
                <h1 class="text-2xl font-black text-slate-950 mt-1 print-title">PT LONDO BELL</h1>
                <p class="text-xs text-slate-400 font-semibold mt-1">Gedung Londo Bell, Jakarta, Indonesia</p>
            </div>
            <div class="text-left sm:text-right">
                <span class="text-xs text-slate-400 font-bold block uppercase tracking-wider">Nomor Invoice</span>
                <span class="text-base font-extrabold text-slate-800 font-mono mt-1 block">{{ $invoice->nomor_invoice }}</span>
                <span class="text-xs text-slate-405 font-semibold mt-1 block">Tanggal: {{ $invoice->created_at->format('d M Y H:i') }}</span>
            </div>
        </div>

        <!-- Shipping & Customer Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100 mb-6">
            <div>
                <h3 class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Penerima</h3>
                <p class="text-sm font-extrabold text-slate-800">{{ $invoice->user->nama_lengkap }}</p>
                <p class="text-xs font-semibold text-slate-500 mt-1">Email: {{ $invoice->user->email }}</p>
                <p class="text-xs font-semibold text-slate-505 mt-0.5">HP: {{ $invoice->user->nomor_hp }}</p>
            </div>
            <div>
                <h3 class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Alamat Pengiriman</h3>
                <p class="text-sm font-semibold text-slate-700 leading-relaxed">{{ $invoice->alamat_pengiriman }}</p>
                <p class="text-xs font-bold text-slate-900 mt-2">Kode Pos: <span class="font-mono bg-slate-50 border border-slate-100 px-2 py-0.5 rounded text-[10px]">{{ $invoice->kode_pos }}</span></p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="mb-6">
            <h3 class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-3.5">Detail Belanja</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase">
                        <th class="py-2.5 px-3">Nama Barang</th>
                        <th class="py-2.5 px-3">Kategori</th>
                        <th class="py-2.5 px-3 text-right">Harga Satuan</th>
                        <th class="py-2.5 px-3 text-center">Kuantitas</th>
                        <th class="py-2.5 px-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoice->items as $item)
                        <tr class="border-b border-slate-50 text-sm font-semibold text-slate-700">
                            <td class="py-3.5 px-3 text-slate-900">{{ $item->nama_barang }}</td>
                            <td class="py-3.5 px-3">
                                <span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md">{{ $item->kategori_barang }}</span>
                            </td>
                            <td class="py-3.5 px-3 text-right font-mono">{{ $item->harga_satuan_formatted }}</td>
                            <td class="py-3.5 px-3 text-center font-mono">{{ $item->kuantitas }}</td>
                            <td class="py-3.5 px-3 text-right font-mono text-slate-900">{{ $item->subtotal_formatted }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Totals calculation -->
        <div class="flex justify-end pt-4 border-t border-slate-100">
            <div class="w-full sm:w-80 space-y-3">
                <div class="flex justify-between items-center text-sm font-semibold text-slate-500">
                    <span>Subtotal Harga</span>
                    <span class="font-mono text-slate-700">{{ $invoice->total_harga_formatted }}</span>
                </div>
                <div class="flex justify-between items-center text-sm font-semibold text-slate-500">
                    <span>Biaya Pengiriman</span>
                    <span class="font-mono text-slate-700">Rp. 0</span>
                </div>
                <hr class="border-slate-100">
                <div class="flex justify-between items-center text-base font-bold text-slate-900">
                    <span>Total Keseluruhan</span>
                    <span class="font-mono text-indigo-600 text-lg">{{ $invoice->total_harga_formatted }}</span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
