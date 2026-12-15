<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKategoriRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $kategoriId = $this->route('kategori') ? $this->route('kategori')->id : null;

        return [
            'ad' => ['required', 'string', 'max:255', Rule::unique('kategoris', 'ad')->ignore($kategoriId)],
            'aciklama' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ad.required' => 'Kategori adı zorunludur.',
            'ad.unique' => 'Bu adda bir kategori zaten mevcuttur.',
            'aciklama.max' => 'Açıklama en fazla 1000 karakter olabilir.',
        ];
    }
}
