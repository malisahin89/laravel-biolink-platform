# Laravel BioLink Platform

Üyelerin kendi adresinde (`site.com/kullaniciadi`) profilini, sosyal hesaplarını ve bağlantılarını paylaştığı bir platform. Laravel 13 ile yazılmıştır, arayüzü Türkçedir.

[Tanıtım videosu](https://youtu.be/ckWqxEljBxE) | [Çalışma anı](https://youtu.be/ckWqxEljBxE?t=164)

![Ana sayfa](SCREENSHOT/pc/public/01-ana-sayfa.png)

## İçindekiler

- [Özellikler](#özellikler)
- [Ekran görüntüleri](#ekran-görüntüleri)
- [Teknolojiler](#teknolojiler)
- [Kurulum](#kurulum)
- [E-posta ve kuyruk](#e-posta-ve-kuyruk)
- [Komutlar](#komutlar)
- [Kurallar ve sınırlar](#kurallar-ve-sınırlar)
- [Testler](#testler)

## Özellikler

### Üyeler

- Ad, soyad, e-posta ve şifreyle kayıt. Hesap, e-postaya gelen kod girildikten sonra açılır.
- Kullanıcı adı kayıtta seçilir (ad ve soyaddan öneri gelir), profil ekranından değiştirilebilir.
- Profil fotoğrafı, biyografi, telefon ve GitHub, Instagram, YouTube, LinkedIn, X, Facebook hesapları.
- Sürükle-bırak sıralanan, tek tek açılıp kapatılabilen bağlantılar.
- Profil sayfasının QR kodu.
- Son 30 günün görüntülenme ve tıklanma istatistikleri.
- Şifre ve e-posta değiştirme, şifre sıfırlama, hesap silme.

### Yönetim

- Kullanıcı arama ve filtreleme.
- Hesap durumu (aktif, pasif, engelli) ve rol değiştirme, hesap silme.
- Hesabı kapatmadan tek bir içeriği kaldırma: fotoğraf, biyografi, sosyal hesap veya bağlantı.
- Kullanıcıya şifre sıfırlama bağlantısı gönderme.
- Site istatistikleri, işlem logu, önbellek temizleme.
- Kullanım Koşulları ve Gizlilik sayfalarını panelden düzenleme.

## Ekran görüntüleri

| Profil sayfası | Panel |
|---|---|
| ![Profil sayfası](SCREENSHOT/pc/public/09-bio-profili.png) | ![Panel](SCREENSHOT/pc/user/01-panel.png) |
| **Profil düzenleme** | **Bağlantılar** |
| ![Profil düzenleme](SCREENSHOT/pc/user/02-profil-duzenle.png) | ![Bağlantılar](SCREENSHOT/pc/user/03-biolink.png) |
| **İstatistik** | **Kullanıcı yönetimi** |
| ![İstatistik](SCREENSHOT/pc/user/04-istatistik.png) | ![Kullanıcı yönetimi](SCREENSHOT/pc/admin/01-kullanicilar.png) |

Tüm ekranlar: [bilgisayar](SCREENSHOT/pc), [tablet](SCREENSHOT/tablet), [telefon](SCREENSHOT/phone)

## Teknolojiler

| Katman | Kullanılan |
|---|---|
| Backend | PHP 8.3+, Laravel 13, Laravel Fortify (giriş ve şifre sıfırlama) |
| Arayüz | Blade, Tailwind CSS 4, Vite, Lucide, SortableJS, qrcode |
| Görsel işleme | Intervention Image (GD) |
| Veritabanı | MySQL |
| Kalite | PHPUnit, Larastan, Pint, GitHub Actions |

## Kurulum

Gereksinimler: PHP 8.3+ (GD eklentisiyle), Composer 2, MySQL, Node.js 20.19+ veya 22.12+

```bash
git clone https://github.com/malisahin89/laravel-biolink-platform.git
cd laravel-biolink-platform

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

Boş bir MySQL veritabanı oluştur ve `.env` dosyasını düzenle:

```ini
APP_URL=http://localhost:8000
DB_DATABASE=laravel_biolink_platform
DB_USERNAME=root
DB_PASSWORD=
```

Ardından:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Geliştirme sırasında sunucu, kuyruk, log ve Vite'ı birlikte çalıştırmak için `composer dev` kullanılabilir.

### İlk yönetici

Siteden kayıt ol, sonra hesaba admin rolü ver:

```bash
php artisan users:role you@example.com admin
```

Admin hesaplarının profil sayfası yoktur. Kendi profil sayfan için ayrı bir hesap kullan.

Alternatif olarak `php artisan migrate --seed`, proje sahibinin örnek profilini ve bir admin hesabını oluşturur. Bu hesapların şifresi `database/seeders/DatabaseSeeder.php` içinde açık yazılıdır; internete açık bir kurulumda hemen değiştir.

## E-posta ve kuyruk

Kayıt kodu, şifre sıfırlama ve e-posta onayı mail ile gönderilir. Varsayılan `MAIL_MAILER=log` ayarında mailler `storage/logs/laravel.log` dosyasına yazılır. Gerçek gönderim için `.env` içinde SMTP ayarla ve `APP_URL` değerini sitenin gerçek adresi yap.

| `QUEUE_CONNECTION` | Davranış |
|---|---|
| `deferred` (varsayılan) | Mail, sayfa döndükten sonra gönderilir. Worker ve cron gerekmez. Başarısız mail yeniden denenmez, hata loga yazılır. |
| `database` | Başarısız mail yeniden denenebilir. `php artisan queue:work` çalışmalı ve her yayından sonra `php artisan queue:restart` verilmelidir. |

## Komutlar

| Komut | Açıklama |
|---|---|
| `php artisan users:role {email} {user\|admin}` | Hesabın rolünü değiştirir. |
| `php artisan users:check-usernames` | Kullanıcı adı yüzünden sayfasına ulaşılamayan üyeleri listeler. Yeni route ekledikten sonra çalıştır. |

## Kurallar ve sınırlar

| Konu | Kural |
|---|---|
| Kullanıcı adı | En az 3 karakter. Route veya `public/` dosyasıyla çakışan adlar alınamaz. |
| Bırakılan kullanıcı adı | 90 gün boyunca başkasına verilmez. |
| Şifre | En az 8 karakter. |
| Kayıt kodu | 10 dakika geçerli, en fazla 5 deneme. |
| Mail | Aynı adrese aynı türden saatte en fazla 5 mail. |
| Bağlantılar | En fazla 50, yalnızca `http` ve `https`. |
| Biyografi | En fazla 1000 karakter. |
| Profil fotoğrafı | JPG, PNG veya GIF, en fazla 4 MB. 800x800 sınırında WebP olarak saklanır. |
| E-posta görünürlüğü | Profil sayfasında varsayılan olarak gizli. |
| İstatistik | Üyenin kendi ziyaretleri ve bilinen botlar sayılmaz. |

## Testler

```bash
composer test
composer analyse
vendor/bin/pint --test
```

## Lisans

[MIT](LICENSE)

## Geliştirici

Muhammet Ali ŞAHİN - [LinkedIn](https://www.linkedin.com/in/muhammetalisahin/)
