<?php

namespace Database\Seeders;

use App\Models\Uye;
use Illuminate\Database\Seeder;

class UyeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $uyeler = [
            ['ad_soyad' => 'Ahmet Yılmaz', 'eposta' => 'ahmet.yilmaz@bto303.edu.tr', 'telefon' => '0532-111-2233', 'uye_no' => 'UYE-10001', 'aktif_mi' => true],
            ['ad_soyad' => 'Ayşe Kaya', 'eposta' => 'ayse.kaya@bto303.edu.tr', 'telefon' => '0542-222-3344', 'uye_no' => 'UYE-10002', 'aktif_mi' => true],
            ['ad_soyad' => 'Mehmet Demir', 'eposta' => 'mehmet.demir@bto303.edu.tr', 'telefon' => '0552-333-4455', 'uye_no' => 'UYE-10003', 'aktif_mi' => true],
            ['ad_soyad' => 'Zeynep Çelik', 'eposta' => 'zeynep.celik@bto303.edu.tr', 'telefon' => '0533-444-5566', 'uye_no' => 'UYE-10004', 'aktif_mi' => true],
            ['ad_soyad' => 'Mustafa Şahin', 'eposta' => 'mustafa.sahin@bto303.edu.tr', 'telefon' => '0544-555-6677', 'uye_no' => 'UYE-10005', 'aktif_mi' => true],
            ['ad_soyad' => 'Elif Yıldız', 'eposta' => 'elif.yildiz@bto303.edu.tr', 'telefon' => '0555-666-7788', 'uye_no' => 'UYE-10006', 'aktif_mi' => true],
            ['ad_soyad' => 'Emre Öztürk', 'eposta' => 'emre.ozturk@bto303.edu.tr', 'telefon' => '0536-777-8899', 'uye_no' => 'UYE-10007', 'aktif_mi' => true],
            ['ad_soyad' => 'Büşra Aydın', 'eposta' => 'busra.aydin@bto303.edu.tr', 'telefon' => '0546-888-9900', 'uye_no' => 'UYE-10008', 'aktif_mi' => true],
            ['ad_soyad' => 'Caner Arslan', 'eposta' => 'caner.arslan@bto303.edu.tr', 'telefon' => '0556-999-0011', 'uye_no' => 'UYE-10009', 'aktif_mi' => true],
            ['ad_soyad' => 'Selin Aksoy', 'eposta' => 'selin.aksoy@bto303.edu.tr', 'telefon' => '0537-123-4567', 'uye_no' => 'UYE-10010', 'aktif_mi' => true],
            ['ad_soyad' => 'Burak Doğan', 'eposta' => 'burak.dogan@bto303.edu.tr', 'telefon' => '0547-234-5678', 'uye_no' => 'UYE-10011', 'aktif_mi' => false],
            ['ad_soyad' => 'Gizem Koç', 'eposta' => 'gizem.koc@bto303.edu.tr', 'telefon' => '0557-345-6789', 'uye_no' => 'UYE-10012', 'aktif_mi' => true],
        ];

        foreach ($uyeler as $item) {
            Uye::firstOrCreate(['eposta' => $item['eposta']], $item);
        }
    }
}
