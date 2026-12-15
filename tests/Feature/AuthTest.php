<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_giris_sayfasi_goruntulenir(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Yönetici Girişi');
        $response->assertSee('admin@bto303.edu.tr');
    }

    public function test_giris_yapmamis_kullanici_korumali_sayfalara_erisemez(): void
    {
        $response = $this->get(route('kitaps.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_gecerli_bilgilerle_giris_yapilabilir(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@bto303.edu.tr',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@bto303.edu.tr',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('kitaps.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_hatali_sifre_ile_giris_yapilamaz(): void
    {
        User::factory()->create([
            'email' => 'admin@bto303.edu.tr',
            'password' => Hash::make('admin123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@bto303.edu.tr',
            'password' => 'yanlis-sifre',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cikis_yapilabilir(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
