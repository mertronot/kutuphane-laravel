# Kütüphane yönetimi · Laravel

**BTÖ-303 · Ara uygulama 1** · [Ders yönergesi](26-27-bto-303-ara-uygulama-1.md) · [Ders notları](docs/ders-notlari.md)

Kitap, üye ve kategori kayıtlarını yönetin. Ödünç verme ve iade işlemlerinin stoklara etkisini panelden izleyin.

## İlk kurulum

Git, PHP 8.2 veya üzeri, Composer 2 ve PDO SQLite eklentisi gerekir. Aşağıdaki komutları yeni bir klasör oluşturabileceğiniz bir terminalde çalıştırın.

```bash
git clone https://github.com/mertronot/bto303-ara-1.git
cd bto303-ara-1
composer install
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

[Uygulamayı localhost üzerinde açın](http://localhost:8000). Sunucuyu durdurmak için **Ctrl+C** kullanın. Sonraki açılışlarda proje klasöründe yalnızca `php artisan serve` çalıştırın.

## İlk deneme

Örnek yönetici hesabı için `admin@bto303.edu.tr` ve `admin123` kullanın. Bu bilgiler yalnızca yerel örnek verilere aittir. Kayıtlar `database/database.sqlite` dosyasındadır. Testleri `php artisan test` ile çalıştırabilirsiniz.

## Ekran görüntüleri

### Yönetim paneli

![Yönetim paneli](docs/ekranlar/1.png)

### Kitap envanteri

![Kitap envanteri](docs/ekranlar/2.png)

---

Bu örnek, derste öğretmen bilgisayarında yapay zekâ desteğiyle geliştirildi. Ders yönergesi özgün ödev koşullarını içerir. Bu sürüm tek bilgisayarda yerel kullanım içindir. Bulut kurulumu gerekmez. Gerçek kişisel verileri ve gizli anahtarları depoya eklemeyin.
