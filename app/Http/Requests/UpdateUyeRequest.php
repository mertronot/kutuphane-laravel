<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUyeRequest extends FormRequest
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
        $uyeId = $this->route('uye') ? $this->route('uye')->id : null;

        return [
            'ad_soyad' => ['required', 'string', 'max:255'],
            'eposta' => ['required', 'string', 'email', 'max:255', Rule::unique('uyes', 'eposta')->ignore($uyeId)],
            'telefon' => ['required', 'string', 'max:20'],
            'uye_no' => ['required', 'string', 'max:50', Rule::unique('uyes', 'uye_no')->ignore($uyeId)],
            'aktif_mi' => ['boolean'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'aktif_mi' => $this->has('aktif_mi'),
        ]);
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ad_soyad.required' => 'Üye ad soyad bilgisi zorunludur.',
            'eposta.required' => 'E-posta adresi zorunludur.',
            'eposta.email' => 'Geçerli bir e-posta adresi giriniz.',
            'eposta.unique' => 'Bu e-posta adresine sahip bir üye zaten kayıtlıdır.',
            'telefon.required' => 'Telefon numarası zorunludur.',
            'uye_no.required' => 'Üye numarası zorunludur.',
            'uye_no.unique' => 'Bu üye numarası daha önce başka bir üyeye atanmıştır.',
        ];
    }
}
