<div align="center">

# 🔗 Laravel BioLink Platform

**Tek adres. Bütün bağlantıların.** Kendi kullanıcı adınla bir sayfa aç, sosyal hesaplarını ve bağlantılarını tek yerden paylaş.

![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
[![Lisans](https://img.shields.io/badge/Lisans-MIT-green)](LICENSE)

[Video](https://youtu.be/ckWqxEljBxE) · [Demo](https://youtu.be/ckWqxEljBxE?t=164) · [Kurulum](#-kurulum) · [Ekran görüntüleri](#-ekran-görüntüleri)

<img src="SCREENSHOT/pc/public/01-ana-sayfa.png" alt="Ana sayfa" width="800">

</div>

## ✨ Özellikler

| | |
|---|---|
| **Profil sayfası** | `site.com/kullaniciadi` adresi, profil fotoğrafı, sosyal hesaplar, QR kod |
| **Bağlantılar** | Sürükle-bırak sıralama |
| **İstatistik** | Son 30 günün görüntülenme ve tıklanmaları |
| **Hesap** | E-posta koduyla kayıt, şifre sıfırlama, e-posta ve şifre değiştirme, hesap silme |
| **Gizlilik** | E-posta adresi varsayılan olarak gizli |
| **Yönetim** | Kullanıcılar, durum ve rol, içerik kaldırma, site istatistikleri, işlem logu |
| **Yasal sayfalar** | Kullanım Koşulları ve Gizlilik, panelden düzenlenir |
| **Arayüz** | Responsive; panelde açık ve koyu tema |

## 📸 Ekran Görüntüleri

| Profil sayfası | Panel |
|---|---|
| ![Profil sayfası](SCREENSHOT/pc/public/09-bio-profili.png) | ![Panel](SCREENSHOT/pc/user/01-panel.png) |
| **Profil düzenleme** | **Bağlantılar** |
| ![Profil düzenleme](SCREENSHOT/pc/user/02-profil-duzenle.png) | ![Bağlantılar](SCREENSHOT/pc/user/03-biolink.png) |
| **Giriş** | **Kayıt** |
| ![Giriş](SCREENSHOT/pc/public/02-giris.png) | ![Kayıt](SCREENSHOT/pc/public/03-kayit.png) |

Tüm ekranlar (yönetim paneli ve hata sayfaları dahil): [bilgisayar](SCREENSHOT/pc) · [tablet](SCREENSHOT/tablet) · [telefon](SCREENSHOT/phone)

## 🚀 Kurulum

**Gereksinimler:** PHP 8.3+ (GD eklentisiyle), MySQL, Composer 2, Node.js 20.19+ veya 22.12+

```bash
git clone https://github.com/malisahin89/laravel-biolink-platform.git
cd laravel-biolink-platform

composer install
npm install
npm run build

cp .env.example .env
php artisan key:generate
```

Boş bir MySQL veritabanı oluştur ve bilgilerini `.env` dosyasına yaz:

```ini
DB_DATABASE=veritabani_adi
DB_USERNAME=kullanici_adi
DB_PASSWORD=sifre
```

Sonra:

```bash
php artisan migrate
php artisan storage:link
php artisan serve        # http://localhost:8000
```

Sunucu, kuyruk, log ve Vite'ı birlikte çalıştırmak için `composer dev` kullanabilirsin.

### İlk admin

Siteden kayıt ol (yerelde kayıt kodu `storage/logs/laravel.log` dosyasına düşer), sonra:

```bash
php artisan users:role you@example.com admin
```

Admin hesabının profil sayfası olmaz; kendi sayfan için ayrı bir hesap kullan.

Alternatif olarak `php artisan migrate --seed`, sahibin profilini ve bir admin hesabını oluşturur.

> [!WARNING]
> Seeder şifresi `database/seeders/DatabaseSeeder.php` içinde yazılıdır. İnternete açık bir kurulumda hemen değiştir.

## ✉️ E-posta ve Kuyruk

Kayıt kodu, şifre sıfırlama ve e-posta değiştirme bağlantıları mail ile gönderilir. `MAIL_MAILER=log` iken `storage/logs/laravel.log` dosyasına yazılır; gerçek gönderim için `.env` içinde SMTP ayarla. `APP_URL` sitenin gerçek adresi olmalı.

| `QUEUE_CONNECTION` | Davranış |
|---|---|
| `deferred` (varsayılan) | Mail, sayfa döndükten sonra gönderilir. Worker ve cron gerekmez (paylaşımlı hosting için uygun). Başarısız mail yeniden denenmez, hata loga yazılır. |
| `database` | Yeniden deneme için. `php artisan queue:work` çalışmalı (`composer dev` bunu kendisi yapar); her yayından sonra `php artisan queue:restart`. |

## 👤 Hesap Kuralları

- Eski `/@kullaniciadi` adresleri `/kullaniciadi` adresine yönlendirilir.
- Bir route'la veya `public/` içindeki bir dosyayla çakışan kullanıcı adları reddedilir. Yeni route ekledikten sonra `php artisan users:check-usernames` çalıştır.
- Bırakılan kullanıcı adı 90 gün boyunca başkasına verilmez.
- Admin hesapları yalnızca yönetim içindir: profil ekranları ve herkese açık sayfaları yoktur. Admin, yönetim ekranlarından kendi hesabını değiştiremez.

## 🧪 Testler

```bash
composer test
composer analyse         # Larastan
vendor/bin/pint --test
```

## 🛠️ Teknolojiler

[Laravel 13](https://laravel.com) · [Laravel Fortify](https://laravel.com/docs/fortify) · [Tailwind CSS 4](https://tailwindcss.com) · [Vite](https://vite.dev) · [MySQL](https://www.mysql.com)

## 📄 Lisans ve Geliştirici

[MIT Lisansı](LICENSE) · **Muhammet Ali ŞAHİN** — [LinkedIn](https://www.linkedin.com/in/muhammetalisahin/)
