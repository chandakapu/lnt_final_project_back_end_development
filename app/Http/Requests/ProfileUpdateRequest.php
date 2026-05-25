<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:40'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'regex:/@gmail\.com$/',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'nomor_hp' => ['required', 'string', 'regex:/^08[0-9]+$/'],
        ];
    }
}
