<?php

namespace Tests\Feature;

use App\Models\Kitap;
use App\Models\Odunc;
use App\Models\User;
use App\Models\Uye;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OduncTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $user = User::factory()->create();
        $this->actingAs($user);
    }

    public function test_odunc_listesi_ve_durum_filtresi_goruntulenir(): void
    {
        $kitap = Kitap::factory()->create();
        $uye = Uye::factory()->create();

        Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'durum' => 'devam_ediyor',
        ]);

        $response = $this->get(route('oduncs.index'));

        $response->assertStatus(200);
        $response->assertSee('Ödünç İşlemleri');
        $response->assertSee($kitap->baslik);
        $response->assertSee($uye->ad_soyad);
    }

    public function test_yeni_odunc_verme_sayfasi_acilir(): void
    {
        $kitap = Kitap::factory()->create(['stok_sayisi' => 3]);
        $uye = Uye::factory()->create(['aktif_mi' => true]);

        $response = $this->get(route('oduncs.create'));

        $response->assertStatus(200);
        $response->assertSee('Yeni Ödünç Ver');
        $response->assertSee($kitap->baslik);
        $response->assertSee($uye->ad_soyad);
    }

    public function test_gecerli_verilerle_odunc_kaydi_olusturulur_ve_stok_azalir(): void
    {
        $kitap = Kitap::factory()->create(['stok_sayisi' => 4]);
        $uye = Uye::factory()->create(['aktif_mi' => true]);

        $postData = [
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'odunc_tarihi' => Carbon::today()->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->addDays(14)->format('Y-m-d'),
            'notlar' => 'Dönem ödevi için teslim edildi.',
        ];

        $response = $this->post(route('oduncs.store'), $postData);

        $response->assertRedirect(route('oduncs.index'));
        $this->assertDatabaseHas('oduncs', [
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'durum' => 'devam_ediyor',
        ]);

        // Stok 4'ten 3'e düşmelidir
        $this->assertEquals(3, $kitap->fresh()->stok_sayisi);
    }

    public function test_eksik_veya_gecersiz_veride_dogrulama_hatasi_verir(): void
    {
        $response = $this->post(route('oduncs.store'), [
            'kitap_id' => '',
            'uye_id' => '',
            'odunc_tarihi' => 'gecersiz-tarih',
            'son_teslim_tarihi' => '',
        ]);

        $response->assertSessionHasErrors([
            'kitap_id',
            'uye_id',
            'odunc_tarihi',
            'son_teslim_tarihi',
        ]);
    }

    public function test_stokta_olmayan_kitap_odunc_verilemez(): void
    {
        // İş Kuralı 1: Kitap stoku 0 ise ödünç verilemez
        $kitap = Kitap::factory()->create(['stok_sayisi' => 0]);
        $uye = Uye::factory()->create(['aktif_mi' => true]);

        $postData = [
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'odunc_tarihi' => Carbon::today()->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->addDays(14)->format('Y-m-d'),
        ];

        $response = $this->post(route('oduncs.store'), $postData);

        $response->assertSessionHasErrors('kitap_id');
        $this->assertDatabaseMissing('oduncs', [
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
        ]);
    }

    public function test_pasif_veya_limitini_dolduran_uye_kitap_odunc_alamaz(): void
    {
        // İş Kuralı 2a: Pasif üye ödünç alamaz
        $pasifUye = Uye::factory()->create(['aktif_mi' => false]);
        $kitap1 = Kitap::factory()->create(['stok_sayisi' => 5]);

        $responsePasif = $this->post(route('oduncs.store'), [
            'kitap_id' => $kitap1->id,
            'uye_id' => $pasifUye->id,
            'odunc_tarihi' => Carbon::today()->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->addDays(14)->format('Y-m-d'),
        ]);

        $responsePasif->assertSessionHasErrors('uye_id');

        // İş Kuralı 2b: Gecikmiş teslimi olan üye ödünç alamaz
        $gecikmisUye = Uye::factory()->create(['aktif_mi' => true]);
        $eskiKitap = Kitap::factory()->create(['stok_sayisi' => 3]);
        Odunc::factory()->create([
            'kitap_id' => $eskiKitap->id,
            'uye_id' => $gecikmisUye->id,
            'odunc_tarihi' => Carbon::today()->subDays(20)->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->subDays(5)->format('Y-m-d'),
            'iade_tarihi' => null,
            'durum' => 'gecikmis',
        ]);

        $kitap2 = Kitap::factory()->create(['stok_sayisi' => 5]);
        $responseGecikmis = $this->post(route('oduncs.store'), [
            'kitap_id' => $kitap2->id,
            'uye_id' => $gecikmisUye->id,
            'odunc_tarihi' => Carbon::today()->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->addDays(14)->format('Y-m-d'),
        ]);

        $responseGecikmis->assertSessionHasErrors('uye_id');

        // İş Kuralı 2c: 3 aktif ödüncü olan üye ödünç alamaz
        $limitUye = Uye::factory()->create(['aktif_mi' => true]);
        for ($i = 0; $i < 3; $i++) {
            $k = Kitap::factory()->create(['stok_sayisi' => 2]);
            Odunc::factory()->create([
                'kitap_id' => $k->id,
                'uye_id' => $limitUye->id,
                'odunc_tarihi' => Carbon::today()->subDays(2)->format('Y-m-d'),
                'son_teslim_tarihi' => Carbon::today()->addDays(12)->format('Y-m-d'),
                'iade_tarihi' => null,
                'durum' => 'devam_ediyor',
            ]);
        }

        $kitap3 = Kitap::factory()->create(['stok_sayisi' => 5]);
        $responseLimit = $this->post(route('oduncs.store'), [
            'kitap_id' => $kitap3->id,
            'uye_id' => $limitUye->id,
            'odunc_tarihi' => Carbon::today()->format('Y-m-d'),
            'son_teslim_tarihi' => Carbon::today()->addDays(14)->format('Y-m-d'),
        ]);

        $responseLimit->assertSessionHasErrors('uye_id');
    }

    public function test_odunc_detay_sayfasi_goruntulenir(): void
    {
        $kitap = Kitap::factory()->create();
        $uye = Uye::factory()->create();
        $odunc = Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
        ]);

        $response = $this->get(route('oduncs.show', $odunc));

        $response->assertStatus(200);
        $response->assertSee($kitap->baslik);
        $response->assertSee($uye->ad_soyad);
    }

    public function test_hizli_iade_alma_aksiyonu_calisir_ve_stok_artar(): void
    {
        $kitap = Kitap::factory()->create(['stok_sayisi' => 2]);
        $uye = Uye::factory()->create();
        $odunc = Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'durum' => 'devam_ediyor',
            'iade_tarihi' => null,
        ]);

        $response = $this->patch(route('oduncs.iade', $odunc));

        $response->assertRedirect(route('oduncs.index'));
        $this->assertEquals('iade_edildi', $odunc->fresh()->durum);
        $this->assertNotNull($odunc->fresh()->iade_tarihi);
        $this->assertEquals(3, $kitap->fresh()->stok_sayisi);
    }

    public function test_odunc_kaydi_silindiginde_stok_dengelenir(): void
    {
        $kitap = Kitap::factory()->create(['stok_sayisi' => 1]);
        $uye = Uye::factory()->create();
        $odunc = Odunc::factory()->create([
            'kitap_id' => $kitap->id,
            'uye_id' => $uye->id,
            'durum' => 'devam_ediyor',
        ]);

        $response = $this->delete(route('oduncs.destroy', $odunc));

        $response->assertRedirect(route('oduncs.index'));
        $this->assertDatabaseMissing('oduncs', ['id' => $odunc->id]);
        $this->assertEquals(2, $kitap->fresh()->stok_sayisi);
    }
}
