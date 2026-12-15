> Dersteki özgün geliştirme notlarıdır. Güncel yerel kurulum için [README](../README.md) dosyasını izleyin.

# Kütüphane Ödünç ve Envanter Yönetim Sistemi (BTÖ-303 Ara Uygulama)

Bu proje, BTÖ-303 dersi kapsamında geliştirilmiş; modern, güvenilir ve konsept tabanlı bir **Kütüphane Ödünç ve Envanter Yönetim Sistemi** web uygulamasıdır.

---

## 1. Konsept Tanımı ve Problem Çözümü (A1)

### Kim Kullanır?
Bu sistemi kütüphane görevlileri, arşiv uzmanları ve kütüphane yöneticileri günlük envanter ve ödünç operasyonlarını yürütmek amacıyla kullanır. Ayrıca kütüphaneye kayıtlı üyelerin (öğrenciler ve araştırmacılar) kitap hareketleri bu sistem üzerinden takip edilir.

### Hangi Problemi Çözer?
Geleneksel veya manuel kütüphane yönetiminde kitapların hangi üyede olduğu, iade sürelerinin geçip geçmediği ve mevcut raf stoklarının takibi ciddi hatalara ve kayıplara yol açmaktadır. Bu web uygulaması, kitapları tematik kategorilere göre kataloglayarak stok yönetimini otomatikleştirir. Üyelerin aktif ödünçlerini denetleyerek kurallara aykırı mükerrer teslimleri, stoksuz ödünç vermeyi ve gecikmiş üyelerin yeni kitap almasını engelleyen iş kuralları sunar. Modern ve duyarlı (responsive) arayüzü sayesinde tüm masaüstü ve mobil cihazlarda kütüphane operasyonlarının eksiksiz ve güvenli yürütülmesini sağlar.

---

## 2. Varlıklar ve Alanlar (Entities - A2)

Sistemde konsepte özgü 4 temel varlık bulunmaktadır (`item`, `data` gibi genel isimler kullanılmamıştır):

1. **`Kategori` (Categories):** Kitapların türlerini ve bölümlerini temsil eder (`id`, `ad`, `aciklama`).
2. **`Kitap` (Books):** Kütüphane envanterindeki kitapları temsil eder (`id`, `kategori_id`, `baslik`, `yazar`, `isbn`, `sayfa_sayisi`, `stok_sayisi`).
3. **`Uye` (Members):** Kütüphaneye kayıtlı okuyucuları temsil eder (`id`, `ad_soyad`, `eposta`, `telefon`, `uye_no`, `aktif_mi`).
4. **`Odunc` (Borrowings):** Kitap ile üye arasındaki ödünç alma ilişkisini ve işlem geçmişini temsil eder (`id`, `kitap_id`, `uye_id`, `odunc_tarihi`, `son_teslim_tarihi`, `iade_tarihi`, `durum`, `notlar`).

---

## 3. Konsepte Özgü İş Kuralları (Business Rules - A3)

1. **İş Kuralı 1: Stok Denetimi ve Stok Senkronizasyonu**
   - *Tanım:* Kütüphanedeki mevcut stoku 0 olan bir kitap ödünç verilemez. Ödünç kaydı açıldığında kitap stoku otomatik olarak 1 eksiltilir. İade işlemi gerçekleştiğinde veya ödünç kaydı silindiğinde stok otomatik olarak 1 artırılarak denge korunur.
   - *Kod Konumu:* `app/Http/Requests/StoreOduncRequest.php` (satır 44-50) ve `app/Http/Controllers/OduncController.php` (satır 71-78, 142-152)
   - *Test:* `tests/Feature/OduncTest.php` (`test_stokta_olmayan_kitap_odunc_verilemez`)

2. **İş Kuralı 2: Üye Durumu, Gecikme ve Aktif Ödünç Limiti**
   - *Tanım:* Üyeliği pasif olan (`aktif_mi = false`) veya üzerinde teslim tarihi geçmiş iade edilmemiş kitabı bulunan üyelere yeni kitap ödünç verilemez. Ayrıca bir üyenin aynı anda en fazla 3 adet aktif ödünç kitabı bulunabilir; 4. kitap talebi engellenir.
   - *Kod Konumu:* `app/Http/Requests/StoreOduncRequest.php` (satır 54-82)
   - *Test:* `tests/Feature/OduncTest.php` (`test_pasif_veya_limitini_dolduran_uye_kitap_odunc_alamaz`)

3. **İş Kuralı 3: Aktif Ödünçteki Kitabın Silinmesini Engelleme**
   - *Tanım:* Üyelerde aktif veya gecikmiş ödünç kaydı bulunan kitaplar silinemez; sistem silme isteğini engelleyerek kullanıcıya hata mesajı bildirir.
   - *Kod Konumu:* `app/Http/Controllers/KitapController.php` (satır 95-103)
   - *Test:* `tests/Feature/KitapTest.php` (`test_aktif_oduncte_olan_kitap_silinemez_kisitlama_calisir`)

---

## 4. Veritabanı İlişkileri (Mermaid ER Diyagramı - B1, B2, G1)

```mermaid
erDiagram
    KATEGORI ||--o{ KITAP : "kategorilendirir (1:N)"
    UYE ||--o{ ODUNC : "odunc_alir (1:N)"
    KITAP ||--o{ ODUNC : "odunc_verilir (1:N)"

    KATEGORI {
        bigint id PK
        string ad
        string aciklama
        timestamps created_at
    }

    KITAP {
        bigint id PK
        bigint kategori_id FK
        string baslik
        string yazar
        string isbn
        integer sayfa_sayisi
        integer stok_sayisi
        timestamps created_at
    }

    UYE {
        bigint id PK
        string ad_soyad
        string eposta
        string telefon
        string uye_no
        boolean aktif_mi
        timestamps created_at
    }

    ODUNC {
        bigint id PK
        bigint kitap_id FK
        bigint uye_id FK
        date odunc_tarihi
        date son_teslim_tarihi
        date iade_tarihi
        string durum
        text notlar
        timestamps created_at
    }
```

---

## 5. Kurulum ve Çalıştırma Adımları (G1, G4)

Projeyi sıfırdan çalıştırmak için terminalde sırasıyla aşağıdaki adımları yürütün:

```bash
# 1. Depoyu klonlayın ve klasöre girin
git clone <repo-adresi>
cd <repo-klasoru>

# 2. Bağımlılıkları yükleyin
composer install

# 3. Ortam dosyasını kopyalayın
cp .env.example .env

# 4. Uygulama anahtarını üretin
php artisan key:generate

# 5. Veritabanını oluşturun ve örnek verilerle doldurun (SQLite)
php artisan migrate:fresh --seed

# 6. Geliştirme sunucusunu başlatın
php artisan serve
```

Uygulamaya tarayıcınızdan `http://localhost:8000` adresinden erişebilirsiniz.

---

## 6. Yönetici Giriş Bilgileri (Test Admin Credentials)

Sistem güvenliği ve yetkisiz erişimlerin engellenmesi amacıyla tüm kütüphane yönetim işlemleri kimlik doğrulama duvarı (`auth` middleware) arkasına alınmıştır. `php artisan migrate:fresh --seed` komutu çalıştırıldığında test yöneticisi hesabı otomatik olarak oluşturulur:

| Bilgi | Değer |
| :--- | :--- |
| **Giriş URL'i** | `http://localhost:8000/login` |
| **E-Posta** | `admin@bto303.edu.tr` |
| **Şifre** | `admin123` |
| **Rol / Yetki** | Kütüphane Yöneticisi (Tam Yetkili) |

> Giriş yapılmadığında doğrudan yönetim rotalarına (`/kitaps`, `/oduncs`, `/uyes`, `/kategoris`) erişilemez ve kullanıcı güvenli bir şekilde giriş ekranına yönlendirilir.

---

## 7. Testleri ve Kod Standartlarını Çalıştırma (F1, F3)

```bash
# Otomatik Feature & Unit testleri çalıştırma (25 test)
php artisan test

# Laravel Pint kod standardı kontrolü
./vendor/bin/pint --test
```
