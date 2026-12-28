# Details / Detaylar

[English](#english) | [Türkçe](#türkçe) | [README](../README.md)

## English

### Tech stack

PHP 8.3+, Laravel 13, Fortify, Blade, Tailwind CSS 4, Vite, Lucide, SortableJS, qrcode, Intervention Image (GD), MySQL, PHPUnit, Larastan, Pint, GitHub Actions.

### Development

`composer dev` runs the server, queue, logs and Vite together.

`php artisan migrate --seed` creates the project owner's sample profile and an admin account. Their password is written in plain text in `database/seeders/DatabaseSeeder.php`; change it at once on any public installation.

Admin accounts have no profile page. Use a separate account for your own.

### E-mail and queue

Sign-up codes, password resets and e-mail confirmations are sent by mail. With the default `MAIL_MAILER=log`, mails are written to `storage/logs/laravel.log`. For real delivery, configure SMTP in `.env` and set `APP_URL` to the real address of the site.

| `QUEUE_CONNECTION` | Behaviour |
|---|---|
| `deferred` (default) | Mail is sent after the page is returned. No worker or cron needed. Failed mail is not retried; the error is logged. |
| `database` | Failed mail can be retried. `php artisan queue:work` must be running, and run `php artisan queue:restart` after every deploy. |

### Commands

| Command | Description |
|---|---|
| `php artisan users:role {email} {user\|admin}` | Changes the role of an account. |
| `php artisan users:check-usernames` | Lists members whose page is unreachable because of their username. Run it after adding routes. |

### Rules and limits

| Subject | Rule |
|---|---|
| Username | At least 3 characters. Names that clash with a route or a `public/` file cannot be taken. |
| Released username | Not given to anyone else for 90 days. |
| Password | At least 8 characters. |
| Sign-up code | Valid for 10 minutes, at most 5 attempts. |
| Mail | At most 5 mails of the same kind per hour to one address. |
| Links | At most 50, `http` and `https` only. |
| Bio | At most 1000 characters. |
| Profile photo | JPG, PNG or GIF, at most 4 MB. Stored as WebP within 800x800. |
| E-mail visibility | Hidden on the profile page by default. |
| Statistics | A member's own visits and known bots are not counted. |

### Tests

```bash
composer test
composer analyse
vendor/bin/pint --test
```

## Türkçe

### Teknolojiler

PHP 8.3+, Laravel 13, Fortify, Blade, Tailwind CSS 4, Vite, Lucide, SortableJS, qrcode, Intervention Image (GD), MySQL, PHPUnit, Larastan, Pint, GitHub Actions.

### Geliştirme

`composer dev` sunucu, kuyruk, log ve Vite'ı birlikte çalıştırır.

`php artisan migrate --seed`, proje sahibinin örnek profilini ve bir admin hesabını oluşturur. Bu hesapların şifresi `database/seeders/DatabaseSeeder.php` içinde açık yazılıdır; internete açık bir kurulumda hemen değiştir.

Admin hesaplarının profil sayfası yoktur. Kendi profil sayfan için ayrı bir hesap kullan.

### E-posta ve kuyruk

Kayıt kodu, şifre sıfırlama ve e-posta onayı mail ile gönderilir. Varsayılan `MAIL_MAILER=log` ayarında mailler `storage/logs/laravel.log` dosyasına yazılır. Gerçek gönderim için `.env` içinde SMTP ayarla ve `APP_URL` değerini sitenin gerçek adresi yap.

| `QUEUE_CONNECTION` | Davranış |
|---|---|
| `deferred` (varsayılan) | Mail, sayfa döndükten sonra gönderilir. Worker ve cron gerekmez. Başarısız mail yeniden denenmez, hata loga yazılır. |
| `database` | Başarısız mail yeniden denenebilir. `php artisan queue:work` çalışmalı ve her yayından sonra `php artisan queue:restart` verilmelidir. |

### Komutlar

| Komut | Açıklama |
|---|---|
| `php artisan users:role {email} {user\|admin}` | Hesabın rolünü değiştirir. |
| `php artisan users:check-usernames` | Kullanıcı adı yüzünden sayfasına ulaşılamayan üyeleri listeler. Yeni route ekledikten sonra çalıştır. |

### Kurallar ve sınırlar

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

### Testler

```bash
composer test
composer analyse
vendor/bin/pint --test
```
