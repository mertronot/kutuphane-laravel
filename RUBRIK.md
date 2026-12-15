# Değerlendirme rubriği (100 puan)

Rubrik 8 kategoride 31 maddeden oluşur ve toplam 100 puandır; teslim için `DEGERLENDIRME.txt` içindeki nihai toplam en az 85 olmalıdır.

Puanlama kuralları:

- Madde tam karşılanmışsa tam puan, kısmen karşılanmışsa yarısı (aşağı yuvarlanır), karşılanmamışsa 0 verilir.
- Kanıtı gösterilemeyen madde 0 alır. Kanıt, çalıştırılan komutun çıktısı ya da dosya yolu (gerekirse satır numarası) olmalıdır.
- H2 maddesinde ajan yalnızca dosyanın varlığını ve kelime sayısını kontrol eder; metnin sana ait olduğunu öğretim elemanı doğrular.

### A. Konsept ve kapsam (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| A1 | README'de konsept açıklaması: kim kullanır, hangi problemi çözer (en az 5 cümle) | 4 | `README.md` ilgili bölümü |
| A2 | En az 3 varlık var ve hepsi konsepte özgü adlar taşıyor (`item`, `data` gibi genel adlar yok) | 3 | `ls app/Models` ve migration dosya adları |
| A3 | En az 2 konsepte özgü iş kuralı uygulanmış ve README'de sayılmış | 3 | Kuralın kodda yeri (dosya ve satır) ve onu sınayan test adı |

### B. Veri katmanı (15 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| B1 | Her varlık için migration var; yabancı anahtarlar `constrained()` ile tanımlı; gereken yerde `unique`/`index` kullanılmış | 4 | `ls database/migrations` ve migration içerikleri |
| B2 | Eloquent ilişkileri iki yönde tanımlı: en az 1 bire çok ve en az 1 çoka çok (ya da ikinci bir bire çok) | 4 | Modellerde `hasMany`, `belongsTo`, `belongsToMany` satırları |
| B3 | Her ana varlık için factory ve seeder var, en az 10 gerçekçi kayıt üretiyor; `migrate:fresh --seed` hatasız | 4 | `php artisan migrate:fresh --seed` çıktısı |
| B4 | Modellerde `$fillable` tanımlı; liste sayfalarında N+1 önlemi (`with()`) var | 3 | İlgili model ve controller satırları |

### C. CRUD işlevselliği (25 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| C1 | En az 2 varlık için `Route::resource` ile 7 rota tanımlı ve çalışıyor | 6 | `php artisan route:list` çıktısı |
| C2 | Create/Edit formlarında `old()` ile eski değer korunuyor; ilişkili alanlar select ile seçiliyor | 5 | İlgili blade dosyaları |
| C3 | Liste sayfasında `paginate()` ve sıralama var | 4 | Controller satırı |
| C4 | En az bir listede arama ya da filtre çalışıyor | 4 | Controller satırı ve ilgili test ya da elle deneme notu |
| C5 | Silmede onay adımı ve `DELETE` metodu var; ilişkili kayıtlar için bilinçli davranış (cascade/restrict) seçilmiş | 3 | Blade dosyası ve migration |
| C6 | Detay (show) sayfası ilişkili kayıtları gösteriyor | 3 | `show.blade.php` |

### D. Doğrulama ve güvenlik (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| D1 | Store/update için Form Request sınıfları var; hata mesajları kullanıcıya gösteriliyor | 4 | `ls app/Http/Requests` ve hata gösteren blade satırı |
| D2 | Tüm formlarda `@csrf` var | 2 | `grep -rn '<form' resources/views` ve `grep -rn '@csrf' resources/views` satır sayıları eşit |
| D3 | `.env` repoda yok, `.env.example` var, repoda parola/anahtar yok | 2 | `git ls-files .env` boş döner; `git ls-files .env.example` dosyayı gösterir |
| D4 | Kullanıcı verisi Blade'de `{{ }}` ile yazdırılıyor; `{!! !!}` yok ya da gerekçeli | 2 | `grep -rn '{!!' resources/views` çıktısı |

### E. Arayüz ve kullanılabilirlik (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| E1 | Ortak layout, gezinme menüsü ve etkin sayfa vurgusu var | 3 | Layout dosyasının yolu (örn. `resources/views/layouts/app.blade.php`) |
| E2 | 375 px genişlikte yatay taşma ya da kaydırma yok | 3 | Ekran görüntüsü ya da tarayıcıda denemenin kısa notu |
| E3 | Boş liste durumu ile başarı ve hata (flash) mesajları var | 2 | İlgili blade parçası |
| E4 | Başlık ve etiketler konsept diliyle tutarlı (genel "Item", "Record" yok) | 2 | Blade dosyalarının taraması |

### F. Test ve kalite (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| F1 | `php artisan test` hatasız; ana varlıkta en az 8 feature test var (CRUD eylemleri, bir doğrulama hatası ve bir iş kuralı dahil) | 5 | `php artisan test` çıktısı (geçen/toplam) |
| F2 | Testler `RefreshDatabase` ve factory kullanıyor | 3 | Test dosyasının başı |
| F3 | Kod stili temiz | 2 | `./vendor/bin/pint --test` çıktısı |

### G. Git, belgeleme ve teslim (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| G1 | README kurulum adımları eksiksiz (klonla, `composer install`, `.env` kopyala, `key:generate`, `migrate --seed`, `serve`) ve Mermaid ER diyagramı var | 3 | `README.md` |
| G2 | Ders süresi içinde en az 8 anlamlı commit atılmış | 3 | `git rev-list --count HEAD` ve `git log --oneline` |
| G3 | Depo private ve [öğretim elemanının e-posta adresi] collaborator olarak eklendi | 2 | `docs/teslim-kaniti.png`; `gh` kuruluysa `gh repo view --json visibility` |
| G4 | Temiz klon testi yapıldı: commit'lenmiş hali boş bir dizine klonlanıp README adımlarıyla çalıştırıldı | 2 | `git clone . ../temiz-klon` ile yapılan kurulumun komut çıktıları |

### H. Yapay zekâ şeffaflığı ve yansıtma (10 puan)

| Kod | Madde | Puan | Kanıt / doğrulama |
| --- | --- | --- | --- |
| H1 | `docs/ai-log/` içinde boş olmayan en az bir konuşma dışa aktarımı var | 3 | `ls -la docs/ai-log` |
| H2 | `docs/YANSITMA.md` en az 200 kelime ve şablondaki 4 soruyu yanıtlıyor | 4 | `wc -w docs/YANSITMA.md` |
| H3 | `DEGERLENDIRME.txt` her madde için kanıt satırı ve iterasyon geçmişi içeriyor | 3 | Dosyanın kendisi |

Kategori toplamları: 10 + 15 + 25 + 10 + 10 + 10 + 10 + 10 = 100.
