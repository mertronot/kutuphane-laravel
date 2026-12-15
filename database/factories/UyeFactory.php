<?php

namespace Database\Factories;

use App\Models\Uye;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Uye>
 */
class UyeFactory extends Factory
{
    protected $model = Uye::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ad_soyad' => fake()->name(),
            'eposta' => fake()->unique()->safeEmail(),
            'telefon' => '05'.fake()->numerify('##-###-####'),
            'uye_no' => 'UYE-'.fake()->unique()->numberBetween(10000, 99999),
            'aktif_mi' => true,
        ];
    }
}
