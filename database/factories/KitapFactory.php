<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Kitap;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kitap>
 */
class KitapFactory extends Factory
{
    protected $model = Kitap::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'baslik' => fake()->catchPhrase(),
            'yazar' => fake()->name(),
            'isbn' => fake()->unique()->isbn13(),
            'sayfa_sayisi' => fake()->numberBetween(80, 850),
            'stok_sayisi' => fake()->numberBetween(1, 15),
        ];
    }
}
