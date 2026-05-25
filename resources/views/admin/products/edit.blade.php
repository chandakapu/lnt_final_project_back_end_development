@extends('layouts.admin')

@section('page_title', 'Ubah Detail Barang')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- Back Button -->
    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-slate-500 hover:text-slate-800 mb-6 transition-all">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        <span>Kembali ke Daftar</span>
    </a>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-900 mb-6">Ubah Informasi Barang</h3>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Left: Foto Barang -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Foto Barang</label>
                    
                    <div class="relative w-full aspect-square bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 overflow-hidden flex flex-col items-center justify-center p-4 hover:border-indigo-400 transition-all group">
                        @if($product->foto_barang)
                            <img id="image-preview" class="absolute inset-0 w-full h-full object-cover" src="{{ asset('storage/' . $product->foto_barang) }}" alt="Preview">
                        @else
                            <img id="image-preview" class="absolute inset-0 w-full h-full object-cover hidden" src="" alt="Preview">
                        @endif
                        
                        <div id="upload-placeholder" class="text-center text-slate-400 p-2 flex flex-col items-center {{ $product->foto_barang ? 'hidden' : '' }}">
                            <svg class="w-12 h-12 mb-2 text-slate-300 group-hover:text-indigo-400 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            <span class="text-[10px] font-bold text-slate-550">Ganti Foto</span>
                        </div>

                        <input 
                            type="file" 
                            name="foto_barang" 
                            id="foto_barang" 
                            accept="image/*"
                            onchange="previewImage(event)"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                        >
                    </div>
                    <span class="text-[10px] text-slate-400 font-semibold block mt-2 text-center">Format JPEG/PNG/WebP, Max 2MB (Biarkan kosong jika tidak diubah)</span>
                    @error('foto_barang')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 text-center">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Right: Product details -->
                <div class="md:col-span-2 space-y-4">
                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-1.5">Kategori Barang</label>
                        <select 
                            name="category_id" 
                            id="category_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            required
                        >
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nama Barang -->
                    <div>
                        <label for="nama_barang" class="block text-sm font-semibold text-slate-700 mb-1.5">Nama Barang</label>
                        <input 
                            type="text" 
                            name="nama_barang" 
                            id="nama_barang" 
                            value="{{ old('nama_barang', $product->nama_barang) }}"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-950 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                            placeholder="Contoh: Asus ROG Strix G15"
                            required
                        >
                        <span class="text-[10px] text-slate-400 font-semibold block mt-1">Minimal 5 huruf, Maksimal 80 huruf</span>
                        @error('nama_barang')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <!-- Harga Barang -->
                        <div>
                            <label for="harga_barang" class="block text-sm font-semibold text-slate-700 mb-1.5">Harga Barang</label>
                            <div class="relative rounded-xl shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-slate-400 text-sm font-bold">Rp.</span>
                                </div>
                                <input 
                                    type="number" 
                                    name="harga_barang" 
                                    id="harga_barang" 
                                    value="{{ old('harga_barang', $product->harga_barang) }}"
                                    class="w-full rounded-xl border border-slate-200 bg-white pl-11 pr-4 py-2.5 text-sm text-slate-950 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 font-mono"
                                    placeholder="0"
                                    min="1"
                                    required
                                >
                            </div>
                            @error('harga_barang')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Stok -->
                        <div>
                            <label for="jumlah_barang" class="block text-sm font-semibold text-slate-700 mb-1.5">Jumlah Stok</label>
                            <input 
                                type="number" 
                                name="jumlah_barang" 
                                id="jumlah_barang" 
                                value="{{ old('jumlah_barang', $product->jumlah_barang) }}"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-950 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500 font-mono"
                                placeholder="0"
                                min="0"
                                required
                            >
                            @error('jumlah_barang')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-50">
                <a 
                    href="{{ route('admin.products.index') }}" 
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

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('image-preview');
            output.src = reader.result;
            output.classList.remove('hidden');
            document.getElementById('upload-placeholder').classList.add('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
