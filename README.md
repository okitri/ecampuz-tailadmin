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
