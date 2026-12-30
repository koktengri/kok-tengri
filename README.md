# Kök Tengri

Tarih, kültür, teknoloji ve gündem üzerine topluluk sitesi: [koktengri.org](https://koktengri.org)

Laravel 13, Filament 5, Blade ve sade CSS ile yazılmıştır. Arayüz `resources/views/layouts/app.blade.php` ve `public/css/koktengri.css` dosyalarındadır. PHP 8.3 veya üstü gerekir.

## Kurulum

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

İlk kayıt olan kullanıcı yönetici olur. Testler: `php artisan test`

## Roller

| Rol | Yetki |
| --- | --- |
| Üye, Yazar | Yazı ve yorum paylaşır, kendi gönderisini düzenler ve siler |
| Editör | Ek olarak yorumları onaylar, tüm gönderileri yönetir, `/cp` paneline girer |
| Yönetici | Ek olarak üyeleri ve rolleri yönetir |

## Yayına alma

`main` dalına gönderilen her değişiklik GitHub Actions ile koktengri.org'a otomatik kurulur.

Sunucudaki `.env` için: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://koktengri.org`, `APP_LOCALE=tr`.
Şifre sıfırlama e-postaları için `MAIL_*` (SMTP) ayarları gerekir.
