# Laravel BioLink Platform

[English](#english) | [Türkçe](#türkçe)

![Home page / Ana sayfa](SCREENSHOT/pc/public/01-ana-sayfa.png)

## English

Your profile, social accounts and links on a single page: `site.com/username`. Built with Laravel 13. The interface is in Turkish.

**[Watch the demo video](https://youtu.be/ckWqxEljBxE)**

### Features

- A profile page with photo, bio, social accounts and a QR code
- Drag-and-drop links that can be switched on and off one by one
- View and click statistics for the last 30 days
- Sign-up confirmed by an e-mailed code, password reset, account deletion
- Admin panel: user management, content removal, logs, editable legal pages

| Profile page | Dashboard |
|---|---|
| ![Profile page](SCREENSHOT/pc/public/09-bio-profili.png) | ![Dashboard](SCREENSHOT/pc/user/01-panel.png) |
| **Links** | **Statistics** |
| ![Links](SCREENSHOT/pc/user/03-biolink.png) | ![Statistics](SCREENSHOT/pc/user/04-istatistik.png) |

More screens: [desktop](SCREENSHOT/pc), [tablet](SCREENSHOT/tablet), [phone](SCREENSHOT/phone)

### Installation

You need PHP 8.3+ (with GD), Composer 2, MySQL and Node.js 20.19+ or 22.12+.

```bash
git clone https://github.com/malisahin89/laravel-biolink-platform.git
cd laravel-biolink-platform
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database, set `APP_URL` and the `DB_*` values in `.env`, then:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Register on the site, then make that account an admin:

```bash
php artisan users:role you@example.com admin
```

More: [e-mail and queue, commands, rules and limits, tests](docs/DETAILS.md#english)

## Türkçe

Profilin, sosyal hesapların ve bağlantıların tek sayfada: `site.com/kullaniciadi`. Laravel 13 ile yazıldı, arayüzü Türkçe.

**[Tanıtım videosunu izle](https://youtu.be/ckWqxEljBxE)**

### Özellikler

- Fotoğraf, biyografi, sosyal hesaplar ve QR kodlu profil sayfası
- Sürükle-bırak sıralanan, tek tek açılıp kapatılan bağlantılar
- Son 30 günün görüntülenme ve tıklanma istatistikleri
- E-postaya gelen kodla kayıt, şifre sıfırlama, hesap silme
- Yönetim paneli: kullanıcı yönetimi, içerik kaldırma, loglar, düzenlenebilir yasal sayfalar

### Kurulum

PHP 8.3+ (GD ile), Composer 2, MySQL ve Node.js 20.19+ veya 22.12+ gerekir.

[Yukarıdaki komutları](#installation) sırayla çalıştır: önce bağımlılıklar, sonra boş bir MySQL veritabanı ve `.env` (`APP_URL`, `DB_*`), ardından `migrate`, `storage:link`, `serve`. İlk yönetici için siteden kayıt olup `users:role` komutunu kullan.

Devamı: [e-posta ve kuyruk, komutlar, kurallar ve sınırlar, testler](docs/DETAILS.md#türkçe)

## License / Lisans

[MIT](LICENSE) - Muhammet Ali ŞAHİN ([LinkedIn](https://www.linkedin.com/in/muhammetalisahin/))
