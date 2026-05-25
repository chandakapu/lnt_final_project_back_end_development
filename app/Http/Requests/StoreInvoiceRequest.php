<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'alamat_pengiriman' => ['required', 'string', 'min:10', 'max:100'],
            'kode_pos' => ['required', 'string', 'size:5', 'regex:/^[0-9]{5}$/'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'alamat_pengiriman.string' => 'Alamat pengiriman harus berupa teks.',
            'alamat_pengiriman.min' => 'Alamat pengiriman minimal harus 10 karakter.',
            'alamat_pengiriman.max' => 'Alamat pengiriman maksimal 100 karakter.',
            'kode_pos.required' => 'Kode pos wajib diisi.',
            'kode_pos.string' => 'Kode pos harus berupa string angka.',
            'kode_pos.size' => 'Kode pos harus terdiri dari tepat 5 digit angka.',
            'kode_pos.regex' => 'Kode pos hanya boleh berisi angka.',
        ];
    }
}
