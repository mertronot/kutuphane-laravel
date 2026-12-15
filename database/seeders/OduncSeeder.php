<?php

namespace Database\Seeders;

use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\Uye;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OduncSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kitaplar = Kitap::all();
        $uyeler = Uye::where('aktif_mi', true)->get();

        if ($kitaplar->isEmpty() || $uyeler->isEmpty()) {
            return;
        }

        $ornekler = [
            [
                'kitap_index' => 0,
                'uye_index' => 0,
                'odunc_gun_once' => 10,
                'son_teslim_gun_sonra' => 5,
                'iade_gun_once' => null,
                'durum' => 'devam_ediyor',
                'notlar' => 'Ders araştırması için alındı.',
            ],
            [
                'kitap_index' => 1,
                'uye_index' => 1,
                'odunc_gun_once' => 25,
                'son_teslim_gun_sonra' => -10,
                'iade_gun_once' => 8,
                'durum' => 'iade_edildi',
                'notlar' => 'Zamanında ve hasarsız teslim edildi.',
            ],
            [
                'kitap_index' => 2,
                'uye_index' => 2,
                'odunc_gun_once' => 20,
                'son_teslim_gun_sonra' => -5,
                'iade_gun_once' => null,
                'durum' => 'gecikmis',
                'notlar' => 'Üyeye gecikme bildirimi iletildi.',
            ],
            [
                'kitap_index' => 3,
                'uye_index' => 3,
                'odunc_gun_once' => 4,
                'son_teslim_gun_sonra' => 11,
                'iade_gun_once' => null,
                'durum' => 'devam_ediyor',
                'notlar' => 'Kütüphane içi okuma kulübü için verildi.',
            ],
            [
                'kitap_index' => 4,
                'uye_index' => 4,
                'odunc_gun_once' => 18,
                'son_teslim_gun_sonra' => -3,
                'iade_gun_once' => 2,
                'durum' => 'iade_edildi',
                'notlar' => 'Sayfa kontrolü yapıldı, temiz.',
            ],
            [
                'kitap_index' => 5,
                'uye_index' => 5,
                'odunc_gun_once' => 2,
                'son_teslim_gun_sonra' => 13,
                'iade_gun_once' => null,
                'durum' => 'devam_ediyor',
                'notlar' => 'Hafta sonu ödevi için ödünç verildi.',
            ],
            [
                'kitap_index' => 6,
                'uye_index' => 6,
                'odunc_gun_once' => 30,
                'son_teslim_gun_sonra' => -15,
                'iade_gun_once' => 14,
                'durum' => 'iade_edildi',
                'notlar' => 'Sorunsuz iade.',
            ],
            [
                'kitap_index' => 7,
                'uye_index' => 7,
                'odunc_gun_once' => 16,
                'son_teslim_gun_sonra' => -1,
                'iade_gun_once' => null,
                'durum' => 'gecikmis',
                'notlar' => 'Teslim süresi 1 gün geçti.',
            ],
            [
                'kitap_index' => 8,
                'uye_index' => 8,
                'odunc_gun_once' => 6,
                'son_teslim_gun_sonra' => 9,
                'iade_gun_once' => null,
                'durum' => 'devam_ediyor',
                'notlar' => 'Proje çalışması için alındı.',
            ],
            [
                'kitap_index' => 9,
                'uye_index' => 9,
                'odunc_gun_once' => 12,
                'son_teslim_gun_sonra' => 3,
                'iade_gun_once' => null,
                'durum' => 'devam_ediyor',
                'notlar' => 'Yazılım mimarisi dersi referansı.',
            ],
            [
                'kitap_index' => 10,
                'uye_index' => 0,
                'odunc_gun_once' => 40,
                'son_teslim_gun_sonra' => -25,
                'iade_gun_once' => 24,
                'durum' => 'iade_edildi',
                'notlar' => 'Önceki döneme ait tamamlanmış ödünç.',
            ],
        ];

        foreach ($ornekler as $item) {
            $kitap = $kitaplar[$item['kitap_index']] ?? $kitaplar->first();
            $uye = $uyeler[$item['uye_index']] ?? $uyeler->first();

            $oduncTarihi = Carbon::now()->subDays($item['odunc_gun_once'])->format('Y-m-d');
            $sonTeslimTarihi = Carbon::now()->addDays($item['son_teslim_gun_sonra'])->format('Y-m-d');
            $iadeTarihi = $item['iade_gun_once'] ? Carbon::now()->subDays($item['iade_gun_once'])->format('Y-m-d') : null;

            Odunc::create([
                'kitap_id' => $kitap->id,
                'uye_id' => $uye->id,
                'odunc_tarihi' => $oduncTarihi,
                'son_teslim_tarihi' => $sonTeslimTarihi,
                'iade_tarihi' => $iadeTarihi,
                'durum' => $item['durum'],
                'notlar' => $item['notlar'],
            ]);
        }
    }
}
