<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\User;
use App\Models\Uye;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KitapTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    public function test_kitap_listesi_goruntulenebilir_ve_sayfalanir(): void
    {
        $kategori = Kategori::factory()->create();
        Kitap::factory()->count(12)->create(['kategori_id' => $kategori->id]);

        $response = $this->get(route('kitaps.index'));

        $response->assertStatus(200);
        $response->assertSee('Kitap Envanteri');
        $response->assertSee($kategori->ad);
    }

    public function test_kitap_arama_ve_kategori_filtresi_calisir(): void
    {
        $kategori1 = Kategori::factory()->create(['ad' => 'Tarih']);
        $kategori2 = Kategori::factory()->create(['ad' => 'Bilim']);

        $kitap1 = Kitap::factory()->create([
            'kategori_id' => $kategori1->id,
            'baslik' => 'Osmanlı Tarihi',
            'yazar' => 'Halil İnalcık',
        ]);

        $kitap2 = Kitap::factory()->create([
            'kategori_id' => $kategori2->id,
            'baslik' => 'Evrenin Yapısı',
            'yazar' => 'Brian Greene',
        ]);

        // Arama testi
        $searchResponse = $this->get(route('kitaps.index', ['q' => 'Osmanlı']));
        $searchResponse->assertStatus(200);
        $searchResponse->assertSee('Osmanlı Tarihi');
        $searchResponse->assertDontSee('Evrenin Yapısı');

        // Kategori filtre testi
        $filterResponse = $this->get(route('kitaps.index', ['kategori_id' => $kategori2->id]));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Evrenin Yapısı');
        $filterResponse->assertDontSee('Osmanlı Tarihi');
    }

    public function test_yeni_kitap_ekleme_sayfasi_goruntulenir(): void
    {
        $kategori = Kategori::factory()->create();

        $response = $this->get(route('kitaps.create'));

        $response->assertStatus(200);
        $response->assertSee('Yeni Kitap Ekle');
        $response->assertSee($kategori->ad);
    }

    public function test_yeni_kitap_basariyla_kaydedilir(): void
    {
        $kategori = Kategori::factory()->create();

        $kitapData = [
            'kategori_id' => $kategori->id,
            'baslik' => 'Kuyucaklı Yusuf',
            'yazar' => 'Sabahattin Ali',
            'isbn' => '9789753638012',
            'sayfa_sayisi' => 220,
            'stok_sayisi' => 5,
        ];

        $response = $this->post(route('kitaps.store'), $kitapData);

        $response->assertRedirect(route('kitaps.index'));
        $this->assertDatabaseHas('kitaps', [
            'isbn' => '9789753638012',
            'baslik' => 'Kuyucaklı Yusuf',
        ]);
    }

    public function test_kitap_eklenirken_gecersiz_veri_dogrulama_hatasi_verir(): void
    {
        $response = $this->post(route('kitaps.store'), [
            'baslik' => '',
            'yazar' => '',
            'isbn' => '',
            'sayfa_sayisi' => -5,
            'stok_sayisi' => -1,
        ]);

        $response->assertSessionHasErrors([
            'kategori_id',
            'baslik',
            'yazar',
            'isbn',
            'sayfa_sayisi',
            'stok_sayisi',
        ]);
    }

    public function test_kitap_detay_sayfasi_ve_iliskili_kayitlar_goruntulenir(): void
    {
        $kategori = Kategori::factory()->create();
        $kitap = Kitap::factory()->create(['kategori_id' => $kategori->id]);
        $uye = Uye::factory()->create();

        $odunc = Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
        ]);

        $response = $this->get(route('kitaps.show', $kitap));

        $response->assertStatus(200);
        $response->assertSee($kitap->baslik);
        $response->assertSee($kategori->ad);
        $response->assertSee($uye->ad_soyad);
    }

    public function test_kitap_bilgileri_guncellenebilir(): void
    {
        $kategori = Kategori::factory()->create();
        $kitap = Kitap::factory()->create(['kategori_id' => $kategori->id]);

        $updateData = [
            'kategori_id' => $kategori->id,
            'baslik' => 'Güncellenmiş Kitap Başlığı',
            'yazar' => 'Yeni Yazar',
            'isbn' => $kitap->isbn,
            'sayfa_sayisi' => 350,
            'stok_sayisi' => 8,
        ];

        $response = $this->put(route('kitaps.update', $kitap), $updateData);

        $response->assertRedirect(route('kitaps.index'));
        $this->assertDatabaseHas('kitaps', [
            'id' => $kitap->id,
            'baslik' => 'Güncellenmiş Kitap Başlığı',
            'stok_sayisi' => 8,
        ]);
    }

    public function test_aktif_oduncte_olmayan_kitap_silinebilir(): void
    {
        $kitap = Kitap::factory()->create();

        $response = $this->delete(route('kitaps.destroy', $kitap));

        $response->assertRedirect(route('kitaps.index'));
        $this->assertDatabaseMissing('kitaps', ['id' => $kitap->id]);
    }

    public function test_aktif_oduncte_olan_kitap_silinemez_kisitlama_calisir(): void
    {
        $kitap = Kitap::factory()->create();
        $uye = Uye::factory()->create();

        Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'durum' => 'devam_ediyor',
        ]);

        $response = $this->delete(route('kitaps.destroy', $kitap));

        $response->assertRedirect(route('kitaps.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('kitaps', ['id' => $kitap->id]);
    }
}
