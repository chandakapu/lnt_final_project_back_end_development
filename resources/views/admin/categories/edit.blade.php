@extends('layouts.admin')

@section('page_title', 'Ubah Kategori Barang')

@section('content')
<div class="max-w-2xl mx-auto">

    <!-- Back Button -->
    <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-slate-500 hover:text-slate-800 mb-6 transition-all">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Kembali ke Daftar</span>
    </a>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-900 mb-6">Ubah Informasi Kategori</h3>

        <form action="{{ route('admin.categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Kategori -->
            <div class="mb-6">
                <label for="nama_kategori" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Kategori</label>
                <input 
                    type="text" 
                    name="nama_kategori" 
                    id="nama_kategori" 
                    value="{{ old('nama_kategori', $category->nama_kategori) }}"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-950 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500" 
                    placeholder="Contoh: Elektronik, Pakaian, Makanan"
                    required
                >
                @error('nama_kategori')
                    <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-50">
                <a 
                    href="{{ route('admin.categories.index') }}" 
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-650 hover:bg-slate-55 shadow-sm transition-all"
                >
                    Batal
                </a>
                <button 
                    type="submit" 
                    class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 font-bold text-sm text-white shadow-md transition-all"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
