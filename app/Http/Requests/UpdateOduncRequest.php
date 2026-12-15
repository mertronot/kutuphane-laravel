<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateOduncRequest extends FormRequest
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
            'kitap_id' => ['required', 'exists:kitaps,id'],
            'uye_id' => ['required', 'exists:uyes,id'],
            'odunc_tarihi' => ['required', 'date'],
            'son_teslim_tarihi' => ['required', 'date', 'after_or_equal:odunc_tarihi'],
            'iade_tarihi' => ['nullable', 'date', 'after_or_equal:odunc_tarihi'],
            'durum' => ['required', 'string', 'in:devam_ediyor,iade_edildi,gecikmis'],
            'notlar' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kitap_id.required' => 'Lütfen kitabı seçiniz.',
            'kitap_id.exists' => 'Seçilen kitap geçersizdir.',
            'uye_id.required' => 'Lütfen üyeyi seçiniz.',
            'uye_id.exists' => 'Seçilen üye geçersizdir.',
            'odunc_tarihi.required' => 'Ödünç alma tarihi zorunludur.',
            'odunc_tarihi.date' => 'Ödünç alma tarihi geçerli bir tarih olmalıdır.',
            'son_teslim_tarihi.required' => 'Son teslim tarihi zorunludur.',
            'son_teslim_tarihi.date' => 'Son teslim tarihi geçerli bir tarih olmalıdır.',
            'son_teslim_tarihi.after_or_equal' => 'Son teslim tarihi, ödünç alma tarihinden önce olamaz.',
            'iade_tarihi.date' => 'İade tarihi geçerli bir tarih olmalıdır.',
            'iade_tarihi.after_or_equal' => 'İade tarihi, ödünç alma tarihinden önce olamaz.',
            'durum.required' => 'Ödünç durumu zorunludur.',
            'durum.in' => 'Geçerli bir ödünç durumu seçiniz.',
            'notlar.max' => 'Not alanı en fazla 1000 karakter olabilir.',
        ];
    }
}
