@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center space-x-2.5">
        <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Faktur Belanja</h1>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($invoices->isEmpty())
            <div class="text-center py-16 text-slate-400 font-semibold flex flex-col items-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                <span>Belum ada transaksi pembelian.</span>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-450 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Nomor Invoice</th>
                            <th class="px-6 py-4">Tanggal Pembelian</th>
                            <th class="px-6 py-4">Alamat Pengiriman</th>
                            <th class="px-6 py-4 text-right">Total Belanja</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoices as $invoice)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 text-sm font-semibold text-slate-700">
                                <td class="px-6 py-4.5 font-mono text-slate-900">{{ $invoice->nomor_invoice }}</td>
                                <td class="px-6 py-4.5 text-slate-500">{{ $invoice->created_at->format('d M Y H:i') }}</td>
                                <td class="px-6 py-4.5 text-slate-600 truncate max-w-xs">{{ $invoice->alamat_pengiriman }}</td>
                                <td class="px-6 py-4.5 text-right font-mono text-indigo-650">{{ $invoice->total_harga_formatted }}</td>
                                <td class="px-6 py-4.5 text-right">
                                    <a 
                                        href="{{ route('invoices.show', $invoice) }}" 
                                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3.5 py-2 rounded-xl text-xs font-bold transition-all inline-block"
                                    >
                                        Lihat & Cetak
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($invoices->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    {{ $invoices->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
