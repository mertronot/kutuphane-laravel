<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriler = [
            ['ad' => 'Dünya Klasikleri', 'aciklama' => 'Tüm dünyada kabul görmüş evrensel edebi başyapıtlar.'],
            ['ad' => 'Türk Edebiyatı', 'aciklama' => 'Cumhuriyet ve Osmanlı dönemi Türk roman, şiir ve denemeleri.'],
            ['ad' => 'Bilim Kurgu ve Fantastik', 'aciklama' => 'Gelecek kurguları, distopyalar ve fantastik evren anlatıları.'],
            ['ad' => 'Tarih ve Araştırma', 'aciklama' => 'Dünya ve Türk tarihi araştırmaları, arşiv incelemeleri.'],
            ['ad' => 'Felsefe ve Düşünce', 'aciklama' => 'Antik çağdan modern döneme düşünce tarihi ve felsefi eserler.'],
            ['ad' => 'Psikoloji ve Davranış Bilimleri', 'aciklama' => 'İnsan davranışı, bilişsel süreçler ve klinik psikoloji.'],
            ['ad' => 'Yazılım ve Bilgisayar Bilimleri', 'aciklama' => 'Programlama dilleri, algoritmalar ve yazılım mimarisi.'],
            ['ad' => 'Kişisel Gelişim ve Liderlik', 'aciklama' => 'Zaman yönetimi, liderlik stratejileri ve verimlilik kılavuzları.'],
            ['ad' => 'Sanat, Tasarım ve Mimarlık', 'aciklama' => 'Görsel sanatlar tarihi, endüstriyel tasarım ve mimari üsluplar.'],
            ['ad' => 'Çocuk ve Gençlik Edebiyatı', 'aciklama' => 'Gelişim çağındaki okuyucular için eğitici ve sürükleyici kitaplar.'],
            ['ad' => 'Ekonomi ve Finans', 'aciklama' => 'Makroekonomi, para piyasaları ve finansal okuryazarlık kaynakları.'],
            ['ad' => 'Biyografi ve Otobiyografi', 'aciklama' => 'Tarihe yön veren düşünür, bilim insanı ve liderlerin hayat öyküleri.'],
        ];

        foreach ($kategoriler as $kat) {
            Kategori::firstOrCreate(['ad' => $kat['ad']], $kat);
        }
    }
}
