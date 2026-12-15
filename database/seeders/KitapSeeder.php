<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Kitap;
use Illuminate\Database\Seeder;

class KitapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriler = Kategori::all();

        if ($kategoriler->isEmpty()) {
            $this->call(KategoriSeeder::class);
            $kategoriler = Kategori::all();
        }

        $kitaplar = [
            [
                'kategori_ad' => 'Dünya Klasikleri',
                'baslik' => 'Suç ve Ceza',
                'yazar' => 'Fyodor Dostoyevski',
                'isbn' => '9789750719387',
                'sayfa_sayisi' => 687,
                'stok_sayisi' => 5,
            ],
            [
                'kategori_ad' => 'Dünya Klasikleri',
                'baslik' => 'Sefiller',
                'yazar' => 'Victor Hugo',
                'isbn' => '9789754589252',
                'sayfa_sayisi' => 1724,
                'stok_sayisi' => 3,
            ],
            [
                'kategori_ad' => 'Dünya Klasikleri',
                'baslik' => 'Dönüşüm',
                'yazar' => 'Franz Kafka',
                'isbn' => '9789750719356',
                'sayfa_sayisi' => 104,
                'stok_sayisi' => 6,
            ],
            [
                'kategori_ad' => 'Türk Edebiyatı',
                'baslik' => 'Saatleri Ayarlama Enstitüsü',
                'yazar' => 'Ahmet Hamdi Tanpınar',
                'isbn' => '9789759955830',
                'sayfa_sayisi' => 382,
                'stok_sayisi' => 4,
            ],
            [
                'kategori_ad' => 'Türk Edebiyatı',
                'baslik' => 'Kürk Mantolu Madonna',
                'yazar' => 'Sabahattin Ali',
                'isbn' => '9789753638029',
                'sayfa_sayisi' => 160,
                'stok_sayisi' => 8,
            ],
            [
                'kategori_ad' => 'Türk Edebiyatı',
                'baslik' => 'Tutunamayanlar',
                'yazar' => 'Oğuz Atay',
                'isbn' => '9789754700114',
                'sayfa_sayisi' => 724,
                'stok_sayisi' => 3,
            ],
            [
                'kategori_ad' => 'Bilim Kurgu ve Fantastik',
                'baslik' => '1984',
                'yazar' => 'George Orwell',
                'isbn' => '9789750718533',
                'sayfa_sayisi' => 352,
                'stok_sayisi' => 7,
            ],
            [
                'kategori_ad' => 'Bilim Kurgu ve Fantastik',
                'baslik' => 'Cesur Yeni Dünya',
                'yazar' => 'Aldous Huxley',
                'isbn' => '9789756902165',
                'sayfa_sayisi' => 272,
                'stok_sayisi' => 4,
            ],
            [
                'kategori_ad' => 'Bilim Kurgu ve Fantastik',
                'baslik' => 'Dune',
                'yazar' => 'Frank Herbert',
                'isbn' => '9786053754831',
                'sayfa_sayisi' => 712,
                'stok_sayisi' => 5,
            ],
            [
                'kategori_ad' => 'Yazılım ve Bilgisayar Bilimleri',
                'baslik' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'yazar' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'sayfa_sayisi' => 464,
                'stok_sayisi' => 4,
            ],
            [
                'kategori_ad' => 'Yazılım ve Bilgisayar Bilimleri',
                'baslik' => 'Design Patterns: Elements of Reusable Object-Oriented Software',
                'yazar' => 'Erich Gamma, Richard Helm, Ralph Johnson, John Vlissides',
                'isbn' => '9780201633610',
                'sayfa_sayisi' => 395,
                'stok_sayisi' => 2,
            ],
            [
                'kategori_ad' => 'Yazılım ve Bilgisayar Bilimleri',
                'baslik' => 'Refactoring: Improving the Design of Existing Code',
                'yazar' => 'Martin Fowler',
                'isbn' => '9780134757599',
                'sayfa_sayisi' => 448,
                'stok_sayisi' => 3,
            ],
            [
                'kategori_ad' => 'Tarih ve Araştırma',
                'baslik' => 'Sapiens: Hayvanlardan Tanrılara İnsan Türünün Kısa Bir Tarihi',
                'yazar' => 'Yuval Noah Harari',
                'isbn' => '9786054729227',
                'sayfa_sayisi' => 412,
                'stok_sayisi' => 6,
            ],
            [
                'kategori_ad' => 'Felsefe ve Düşünce',
                'baslik' => 'Devlet',
                'yazar' => 'Platon',
                'isbn' => '9789754582963',
                'sayfa_sayisi' => 372,
                'stok_sayisi' => 5,
            ],
            [
                'kategori_ad' => 'Psikoloji ve Davranış Bilimleri',
                'baslik' => 'İnsanın Anlam Arayışı',
                'yazar' => 'Viktor E. Frankl',
                'isbn' => '9789758240401',
                'sayfa_sayisi' => 166,
                'stok_sayisi' => 7,
            ],
        ];

        foreach ($kitaplar as $item) {
            $kat = $kategoriler->firstWhere('ad', $item['kategori_ad']) ?? $kategoriler->first();
            Kitap::firstOrCreate(
                ['isbn' => $item['isbn']],
                [
                    'kategori_id' => $kat->id,
                    'baslik' => $item['baslik'],
                    'yazar' => $item['yazar'],
                    'sayfa_sayisi' => $item['sayfa_sayisi'],
                    'stok_sayisi' => $item['stok_sayisi'],
                ]
            );
        }
    }
}
