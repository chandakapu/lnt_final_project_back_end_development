<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'nama_barang' => ['required', 'string', 'min:5', 'max:80'],
            'harga_barang' => ['required', 'integer', 'min:1'],
            'jumlah_barang' => ['required', 'integer', 'min:0'],
            'foto_barang' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori barang wajib dipilih.',
            'category_id.exists' => 'Kategori barang yang dipilih tidak valid.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.min' => 'Nama barang minimal harus 5 karakter.',
            'nama_barang.max' => 'Nama barang maksimal 80 karakter.',
            'harga_barang.required' => 'Harga barang wajib diisi.',
            'harga_barang.integer' => 'Harga barang harus berupa angka.',
            'harga_barang.min' => 'Harga barang minimal harus Rp. 1.',
            'jumlah_barang.required' => 'Jumlah barang wajib diisi.',
            'jumlah_barang.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah_barang.min' => 'Jumlah barang minimal 0.',
            'foto_barang.required' => 'Foto barang wajib diunggah.',
            'foto_barang.image' => 'File harus berupa gambar.',
            'foto_barang.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'foto_barang.max' => 'Ukuran gambar maksimal adalah 2MB.',
        ];
    }
}
