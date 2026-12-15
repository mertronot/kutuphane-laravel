<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreKitapRequest extends FormRequest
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
        return [
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'baslik' => ['required', 'string', 'max:255'],
            'yazar' => ['required', 'string', 'max:255'],
            'isbn' => ['required', 'string', 'max:20', 'unique:kitaps,isbn'],
            'sayfa_sayisi' => ['required', 'integer', 'min:1'],
            'stok_sayisi' => ['required', 'integer', 'min:0'],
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
            'kategori_id.required' => 'Lütfen bir kategori seçiniz.',
            'kategori_id.exists' => 'Seçilen kategori geçersizdir.',
            'baslik.required' => 'Kitap başlığı zorunludur.',
            'yazar.required' => 'Yazar adı zorunludur.',
            'isbn.required' => 'ISBN numarası zorunludur.',
            'isbn.unique' => 'Bu ISBN numarasına sahip bir kitap zaten kayıtlıdır.',
            'sayfa_sayisi.required' => 'Sayfa sayısı zorunludur.',
            'sayfa_sayisi.min' => 'Sayfa sayısı en az 1 olmalıdır.',
            'stok_sayisi.required' => 'Stok adedi zorunludur.',
            'stok_sayisi.min' => 'Stok adedi 0 veya daha büyük bir değer olmalıdır.',
        ];
    }
}
