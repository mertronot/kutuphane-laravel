<?php

namespace Database\Factories;

use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\Uye;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Odunc>
 */
class OduncFactory extends Factory
{
    protected $model = Odunc::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $oduncTarihi = fake()->dateTimeBetween('-30 days', 'now');
        $sonTeslimTarihi = (clone $oduncTarihi)->modify('+15 days');

        return [
            'kitap_id' => Kitap::factory(),
            'uye_id' => Uye::factory(),
            'odunc_tarihi' => $oduncTarihi->format('Y-m-d'),
            'son_teslim_tarihi' => $sonTeslimTarihi->format('Y-m-d'),
            'iade_tarihi' => null,
            'durum' => 'devam_ediyor',
            'notlar' => fake()->boolean(40) ? fake()->sentence() : null,
        ];
    }
}
