
# 🔗 Custom Link Sharing Platform – Laravel 13 Bootstrap UI Auth

Bu proje, kullanıcıların **kendi seçtikleri kullanıcı adıyla** kayıt olup, kendi bağlantılarını kolayca paylaşabilecekleri bir sistemdir. Laravel 13, Tailwind CSS 4 ve Laravel Fortify kimlik doğrulaması kullanılarak geliştirilmiştir.

---
## 🎥 Video Tanıtımı

- 📽️ **Proje Tanıtım Videosu:**  
  [YouTube Video Linki](https://youtu.be/ckWqxEljBxE)

- ⚙️ **Çalışma Anı (Demo):**  
  [YouTube Çalışma Videosu - Belirli Zaman Damgası](https://youtu.be/ckWqxEljBxE?t=164)

---
## 📸 Proje Görselleri

Tüm ekranlar (yönetim paneli ve hata sayfaları dahil): [bilgisayar](SCREENSHOT/pc) · [tablet](SCREENSHOT/tablet) · [telefon](SCREENSHOT/phone)

### Ana Sayfa
![Ana Sayfa](SCREENSHOT/pc/public/01-ana-sayfa.png)

### Giriş Sayfası
![Giriş Sayfası](SCREENSHOT/pc/public/02-giris.png)

### Üyelik Sayfası
![Üyelik Sayfası](SCREENSHOT/pc/public/03-kayit.png)

### Kullanıcı Sayfası
![Kullanıcı Sayfası](SCREENSHOT/pc/user/01-panel.png)

### Kullanıcı Edit Sayfası
![Kullanıcı Edit Sayfası](SCREENSHOT/pc/user/02-profil-duzenle.png)

### Bio Link Sayfası
![Bio Link Sayfası](SCREENSHOT/pc/user/03-biolink.png)

### Bio Sayfası
![Bio Sayfası](SCREENSHOT/pc/public/09-bio-profili.png)

---

## 🧩 Özellikler

- ✅ E-posta koduyla doğrulanan kayıt ve giriş
- ✅ Kullanıcı adı seçimiyle özel bağlantı sayfası (örnek: `site.com/kullaniciadi`)
- ✅ Kişisel bağlantı yönetimi ve paylaşımı
- ✅ Responsive, açık ve koyu temalı yönetim paneli
- ✅ Laravel 13 ile güvenli ve ölçeklenebilir yapı

---

## 🚀 Kurulum

Aşağıdaki adımları takip ederek projeyi kendi ortamınızda çalıştırabilirsiniz.

**Gereksinimler:** PHP 8.3+, Composer 2, Node.js 20.19+ veya 22.12+

### 1. Projeyi Klonla

```bash
git clone https://github.com/malisahin89/laravel12-bootstrap-ui-auth.git
cd laravel12-bootstrap-ui-auth
```

### 2. Bağımlılıkları Kur

```bash
composer install
npm install
npm run build
```

### 3. Ortam Dosyasını Ayarla

```bash
cp .env.example .env
php artisan key:generate
```

`.env` dosyasında aşağıdaki alanları kendi veritabanı bilgilerine göre doldur:

```
DB_DATABASE=veritabani_adi
DB_USERNAME=kullanici_adi
DB_PASSWORD=sifre
```

### 4. Veritabanını Hazırla

```bash
php artisan migrate
```

Sahibin profilini ve admin hesabını da oluşturmak için `php artisan migrate --seed` kullan. Şifreler `database/seeders/DatabaseSeeder.php` içinde yazılı olduğundan, internete açık bir kurulumda hemen değiştir.


### 5. Symlink oluştur

```bash
php artisan storage:link
```

### 6. Geliştirme Sunucusunu Başlat

```bash
php artisan serve
```

Sunucu, kuyruk, log ve Vite'ı birlikte çalıştırmak için `composer dev` kullanabilirsin.

E-postalar `QUEUE_CONNECTION=deferred` ile, sayfa kullanıcıya döndükten sonra gönderilir: queue worker ya da cron gerekmez (paylaşımlı hosting için uygun). Gönderilemeyen mail yeniden denenmez, hata loga yazılır. Yeniden deneme istersen `database` yap ve `php artisan queue:work` çalıştır (`composer dev` bunu kendisi yapar); her yayından sonra `php artisan queue:restart` gerekir. Her iki durumda da `APP_URL` sitenin gerçek adresi olmalı.

### Testler

```bash
composer test
composer analyse   # Larastan
vendor/bin/pint --test
```

Artık projeyi `http://localhost:8000` üzerinden görüntüleyebilirsin.

---

## ⬆️ Laravel 12 Kurulumundan Güncelleme

```bash
composer install
npm install
npm run build
php artisan optimize:clear
```

- Oturum çerezi adı ve oturum serileştirme biçimi değiştiği için kullanıcıların bir kez yeniden giriş yapması gerekir.
- Cache anahtar öneki değişti; eski cache kayıtları kullanılmaz. Eski öneki korumak için `CACHE_PREFIX` tanımlayabilirsin.
- Eski sürüm profil ve bağlantı verilerini HTML escape edilmiş halde kaydediyordu (`O'Brien` ekranda `O&#039;Brien` görünür). Mevcut kayıtları temizlemek için önce değişiklikleri önizle, sonra uygula:

```bash
php artisan users:decode-entities
php artisan users:decode-entities --apply
```

  `--apply` eski değerleri `storage/app/private/backups/` altına yedekler.

---

## 🛠️ Kullanılan Teknolojiler

- [Laravel 13](https://laravel.com)
- [Vite](https://vite.dev) + [Tailwind CSS 4](https://tailwindcss.com)
- [Laravel Fortify](https://laravel.com/docs/fortify) (kimlik doğrulama)
- [MySQL](https://www.mysql.com)

---

## 📄 Lisans

Bu proje açık kaynaklıdır ve [MIT Lisansı](LICENSE) ile lisanslanmıştır.

---

## 💻 Geliştirici

Muhammet Ali ŞAHİN – [LinkedIn Profilim](https://www.linkedin.com/in/muhammetalisahin/)

## Accounts

- Profile pages are at `/{username}`; old `/@username` addresses redirect. Usernames that match a route or a file in `public/` are refused. After adding a route, run `php artisan users:check-usernames`.

- Admins (`/admin/users`, `/admin/site`, `/admin/logs`) view accounts, change status and role, delete accounts, and see site statistics and the action log. They cannot change their own account there. Admin accounts are for management only: they have no profile screens and no public page.
- Appoint the first admin: `php artisan users:role you@example.com admin`
- A username that is given up stays reserved for 90 days. Email addresses are hidden on public pages unless the member turns them on.
- Registration codes, password reset and email change links are sent by mail. With `MAIL_MAILER=log` they are written to `storage/logs/laravel.log`; configure SMTP in `.env` for real delivery.
