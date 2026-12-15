<?php

namespace App\Http\Requests;

use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\Uye;
use Carbon\Carbon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOduncRequest extends FormRequest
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
            'notlar' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Configure the validator instance with business rules.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $kitapId = $this->input('kitap_id');
            $uyeId = $this->input('uye_id');

            if ($kitapId) {
                $kitap = Kitap::find($kitapId);
                // İş Kuralı 1: Kitabın stoku 0 ise veya mevcut değilse ödünç verilemez
                if ($kitap && $kitap->stok_sayisi < 1) {
                    $v->errors()->add('kitap_id', 'Bu kitabın kütüphanedeki mevcut stoku tükenmiştir; ödünç verilemez.');
                }
            }

            if ($uyeId) {
                $uye = Uye::find($uyeId);
                if ($uye) {
                    // İş Kuralı 2a: Pasif/askıya alınmış üye ödünç alamaz
                    if (! $uye->aktif_mi) {
                        $v->errors()->add('uye_id', 'Üyenin kütüphane kaydı pasif/askıdadır; yeni kitap ödünç verilemez.');
                    }

                    // İş Kuralı 2b: Üyenin gecikmiş teslimi varsa yeni kitap alamaz
                    $gecikmisKayitVar = Odunc::where('uye_id', $uyeId)
                        ->whereNull('iade_tarihi')
                        ->where('son_teslim_tarihi', '<', Carbon::today())
                        ->exists();

                    if ($gecikmisKayitVar) {
                        $v->errors()->add('uye_id', 'Üyenin iade süresi geçmiş teslim edilmemiş kitabı bulunmaktadır; yeni ödünç verilemez.');
                    }

                    // İş Kuralı 2c: Maksimum 3 aktif ödünç limiti
                    $aktifOduncSayisi = Odunc::where('uye_id', $uyeId)
                        ->whereNull('iade_tarihi')
                        ->whereIn('durum', ['devam_ediyor', 'gecikmis'])
                        ->count();

                    if ($aktifOduncSayisi >= 3) {
                        $v->errors()->add('uye_id', 'Bir üye aynı anda en fazla 3 aktif ödünç kitaba sahip olabilir (Mevcut: '.$aktifOduncSayisi.').');
                    }
                }
            }
        });
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kitap_id.required' => 'Lütfen ödünç verilecek kitabı seçiniz.',
            'kitap_id.exists' => 'Seçilen kitap geçersizdir.',
            'uye_id.required' => 'Lütfen kitabı alacak üyeyi seçiniz.',
            'uye_id.exists' => 'Seçilen üye geçersizdir.',
            'odunc_tarihi.required' => 'Ödünç alma tarihi zorunludur.',
            'odunc_tarihi.date' => 'Ödünç alma tarihi geçerli bir tarih olmalıdır.',
            'son_teslim_tarihi.required' => 'Son teslim tarihi zorunludur.',
            'son_teslim_tarihi.date' => 'Son teslim tarihi geçerli bir tarih olmalıdır.',
            'son_teslim_tarihi.after_or_equal' => 'Son teslim tarihi, ödünç alma tarihinden önce olamaz.',
            'notlar.max' => 'Not alanı en fazla 1000 karakter olabilir.',
        ];
    }
}
