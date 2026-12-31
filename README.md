# eCampuz TailAdmin

Aplikasi multi-modul (eAdmisi, eSPMI, ePembayaran, ePortal) berbasis **Laravel 12**, **Tailwind CSS v4**, **Alpine.js**, dan **Vite**. Login memakai **magic link** (tanpa password).

## Prasyarat

Pastikan perangkat sudah terpasang:

- **PHP >= 8.4** beserta ekstensi bawaan Laravel (pdo_sqlite, mbstring, openssl, dll.)
- **Composer**
- **Node.js 22** dan **npm** (disarankan Node 22; sesuai `.node-version`/`.php-version` jika memakai version manager)
- **Git**

## Menjalankan Project dari Awal

1. **Clone repository**

   ```bash
   git clone <url-repository-github> ecampuz-tailadmin
   cd ecampuz-tailadmin
   ```

2. **Install dependency PHP**

   ```bash
   composer install
   ```

3. **Install dependency frontend**

   ```bash
   npm install
   ```

4. **Siapkan file `.env`**

   Repository sudah menyertakan file `.env` (lihat juga `.env.before_lerd`). Jika `.env` belum ada, salin salah satunya:

   ```bash
   cp .env.before_lerd .env
   ```

   Lalu pastikan `APP_KEY` terisi; jika masih kosong jalankan:

   ```bash
   php artisan key:generate
   ```

   Secara default aplikasi memakai database **SQLite** (`DB_CONNECTION=sqlite`).

5. **Siapkan database SQLite**

   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

   Perintah `--seed` akan mengisi data awal (akun demo, periode, program studi, fakultas, mahasiswa, dan data ePembayaran).

6. **Build asset frontend**

   ```bash
   npm run build
   ```

7. **Jalankan aplikasi**

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000` di browser.

   Untuk pengembangan dengan hot reload dan log viewer, jalankan di dua terminal:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

   Atau gunakan `composer run dev` bila ingin menjalankan server, queue, log (`pail`), dan Vite sekaligus.

### Catatan email magic link di lokal

Tautan login dikirim lewat email. Agar mudah dibaca tanpa setup SMTP:

- Set `MAIL_MAILER=log` di `.env`, lalu tautan muncul di `storage/logs/laravel.log`.
- Atau gunakan **Mailpit** (khusus pengguna `lerd`, tersedia di `http://localhost:8025`).

### (Opsional) Jika memakai `lerd`

Project ini menyertakan `.lerd.yaml`. Dengan `lerd` terpasang, cukup jalankan `lerd link` di folder project (atau gunakan perintah lerd sesuai kebutuhan), lalu buka domain `.test` yang terdaftar.

## Menjalankan Test

```bash
composer test
```

## Akun Aplikasi (Login Magic Link — Tanpa Password)

Login sekarang menggunakan **magic link**: user cukup memasukkan email,
lalu tautan masuk (berlaku sekali, 15 menit) dikirim ke email tersebut —
tidak ada password/captcha (`MagicLoginController`, `POST /signin`).

Project ini berisi banyak modul/aplikasi. Setiap aplikasi memiliki
dashboard sendiri; setelah login, user diarahkan ke dashboard aplikasinya
berdasarkan `app` + `role` akun (`User::homePath()`).

| Aplikasi | Email                    | Role             | Dashboard           |
|----------|--------------------------|------------------|---------------------|
| eAdmisi  | muhargawibowo@gmail.com  | Admin Admisi + Admin SPMI (multi-role) | `/apps` (pemilih modul) |
| eAdmisi  | oxxivinci.art@gmail.com  | Administrator    | `/apps` (pemilih modul) |

> Di lingkungan lokal, email magic link tidak terkirim ke inbox asli —
> baca tautannya di Mailpit (http://localhost:8025) atau log Laravel.
> Kolom `password` di tabel `users` masih terisi hash demo
> (`ecampuz^_^`) untuk kompatibilitas seeder, tetapi **tidak dipakai
> untuk login**. Akun dibuat/diperbarui lewat `php artisan db:seed`
> (`database/seeders/DatabaseSeeder.php`); aplikasi/role baru
> ditambahkan dengan baris baru di tabel ini + mapping dashboard-nya.

## License

Refer to our [LICENSE](https://tailadmin.com/license) page for more information.
