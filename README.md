# Kütüphane yönetimi · Laravel

**BTÖ-303** · [Ders yönergesi](ders-yonergesi.md) · [Ders notları](docs/ders-notlari.md)

Kütüphane Yönetimi, kitap envanteri, üyelik ve ödünç işlemleri için Laravel tabanlı bir web uygulamasıdır. Yetkili kullanıcılar kitap, kategori ve üye kayıtlarını yönetebilir. Sistem, ödünç verme ve iade işlemlerinde stok miktarını günceller ve teslim tarihi geçen kitapları yönetim panelinde gösterir.

## İlk kurulum

Git, PHP 8.2 veya üzeri, Composer 2 ve PDO SQLite eklentisi gerekir. Aşağıdaki komutları yeni bir klasör oluşturabileceğiniz bir terminalde çalıştırın.

```bash
git clone https://github.com/mertronot/kutuphane-laravel.git
cd kutuphane-laravel
composer install
php -r "if (!file_exists('.env')) copy('.env.example', '.env');"
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

[Uygulamayı localhost üzerinde açın](http://localhost:8000). Sunucuyu durdurmak için **Ctrl+C** kullanın. Sonraki açılışlarda proje klasöründe yalnızca `php artisan serve` çalıştırın.

## Kullanım

Örnek yönetici hesabı için `admin@bto303.edu.tr` ve `admin123` kullanın. Bu bilgiler yalnızca yerel örnek verilere aittir. Kayıtlar `database/database.sqlite` dosyasındadır. Testleri `php artisan test` ile çalıştırabilirsiniz.

## Ekran görüntüleri

### Yönetim paneli

![Yönetim paneli](docs/ekranlar/1.png)

### Kitap envanteri

![Kitap envanteri](docs/ekranlar/2.png)

---

Bu sürüm, bulut hizmeti yapılandırması gerektirmeden yerel ortamda çalışır. Kişisel veriler ve gizli anahtarlar sürüm kontrolü dışında tutulmalıdır.
