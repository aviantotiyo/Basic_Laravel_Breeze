# BasicLaravel – Laravel Auth Boilerplate (Blade + Breeze Logic)

BasicLaravel adalah **boilerplate Laravel** dengan sistem autentikasi lengkap berbasis **Laravel Breeze (logic only)** dan **Blade custom UI**.

Project ini dirancang sebagai **fondasi reusable** untuk berbagai project Laravel berikutnya, dengan fokus pada:

-   Stabil
-   Mudah dikembangkan
-   Tidak bergantung pada UI Breeze bawaan
-   Email & auth flow yang jelas dan production-ready

---

## ✨ Fitur Utama

### 🔐 Autentikasi Lengkap

-   ✅ Registrasi user
-   ✅ Login & Logout
-   ✅ Email verification
-   ✅ Forgot password
-   ✅ Reset password
-   ✅ Proteksi route dengan `auth` & `verified`

### ✉️ Email

-   SMTP MailerSend (atau SMTP lain)
-   Email verification
-   Reset password email
-   URL email disesuaikan dengan route Blade

### 🧱 Arsitektur

-   Blade custom (bebas ganti UI)
-   Logic auth tetap Breeze (aman update)
-   Controller disesuaikan untuk web (redirect, bukan JSON)
-   Tidak menggunakan Inertia / SPA

---

## 📁 Struktur Penting

---

## 🔀 Route Overview

### Public (Guest)

| URL                       | Method | Keterangan           |
| ------------------------- | ------ | -------------------- |
| `/registrasi`             | GET    | Form registrasi      |
| `/register`               | POST   | Proses registrasi    |
| `/login`                  | GET    | Form login           |
| `/login`                  | POST   | Proses login         |
| `/forgot-password`        | GET    | Form lupa password   |
| `/forgot-password`        | POST   | Kirim email reset    |
| `/reset-password/{token}` | GET    | Form reset password  |
| `/reset-password`         | POST   | Simpan password baru |

### Authenticated

| URL                                | Method | Middleware     |
| ---------------------------------- | ------ | -------------- |
| `/email/verify`                    | GET    | auth           |
| `/verify-email/{id}/{hash}`        | GET    | auth, signed   |
| `/email/verification-notification` | POST   | auth           |
| `/dashboard`                       | GET    | auth, verified |
| `/logout`                          | POST   | auth           |

---

## ⚙️ Konfigurasi Email Reset Password (PENTING)

Laravel default mengirim link reset password ke `/password-reset/...`.

Project ini **menggunakan route custom** `/reset-password/{token}` dengan override resmi Laravel.

### Lokasi:

`app/Providers/AppServiceProvider.php`

```php
use Illuminate\Auth\Notifications\ResetPassword;

public function boot(): void
{
    ResetPassword::createUrlUsing(function ($user, string $token) {
        return url('/reset-password/'.$token.'?email='.urlencode($user->email));
    });
}


APP_NAME=BasicLaravel
APP_ENV=local
APP_KEY=base64:xxxx
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_DATABASE=basiclaravel
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailersend.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=YOUR_MAILERSEND_API_KEY
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@yourdomain.com
MAIL_FROM_NAME="BasicLaravel"

composer install
php artisan key:generate
php artisan migrate
php artisan serve
```
