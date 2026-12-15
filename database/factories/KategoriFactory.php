<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kategori>
 */
class KategoriFactory extends Factory
{
    protected $model = Kategori::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kategoriler = [
            'Bilim Kurgu ve Fantastik',
            'Türk Edebiyatı ve Roman',
            'Dünya Klasikleri',
            'Tarih ve Araştırma',
            'Felsefe ve Düşünce',
            'Psikoloji ve Davranış',
            'Yazılım ve Bilgisayar Bilimleri',
            'Kişisel Gelişim ve Liderlik',
            'Sanat ve Mimarlık',
            'Çocuk ve Gençlik Edebiyatı',
            'Ekonomi ve İş Dünyası',
            'Biyografi ve Anı',
        ];

        return [
            'ad' => fake()->unique()->randomElement($kategoriler).' '.fake()->unique()->numberBetween(10, 9999),
            'aciklama' => fake()->paragraph(2),
        ];
    }
}
