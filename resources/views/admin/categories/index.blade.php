@extends('layouts.admin')

@section('page_title', 'Daftar Kategori Barang')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-bold text-slate-800">Manajemen Kategori</h3>
        <a 
            href="{{ route('admin.categories.create') }}" 
            class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-4 py-2.5 rounded-xl text-sm shadow-md transition-all flex items-center space-x-2"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
            <span>Tambah Kategori</span>
        </a>
    </div>

    <!-- Category Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($categories->isEmpty())
            <div class="text-center py-16 text-slate-400 font-semibold">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-350" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                <span>Belum ada kategori terdaftar.</span>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-slate-450 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Nama Kategori</th>
                            <th class="px-6 py-4">Jumlah Barang Terikat</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr class="border-b border-slate-50 hover:bg-slate-50/50 text-sm font-semibold text-slate-700">
                                <td class="px-6 py-4.5 text-slate-900">{{ $category->nama_kategori }}</td>
                                <td class="px-6 py-4.5">
                                    <span class="bg-indigo-50 text-indigo-700 px-2.5 py-1 rounded-full text-xs font-bold">
                                        {{ $category->products_count }} Barang
                                    </span>
                                </td>
                                <td class="px-6 py-4.5 text-right flex items-center justify-end space-x-2">
                                    <a 
                                        href="{{ route('admin.categories.edit', $category) }}" 
                                        class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg text-xs"
                                    >
                                        Edit
                                    </a>
                                    
                                    <form 
                                        action="{{ route('admin.categories.destroy', $category) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');"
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
            @if($categories->hasPages())
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    {{ $categories->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection
