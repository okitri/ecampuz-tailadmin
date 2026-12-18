# Design Rules — eCampuz TailAdmin

> File ini adalah sumber aturan UI/UX untuk project ini dan dipakai sebagai panduan
> saat vibe coding. Setiap perubahan tampilan harus mengikuti rules di sini.
> Tambahkan aturan baru di section yang sesuai, lalu catat di Changelog.
>
> Konvensi teknis yang sudah ada (struktur komponen Blade, RTL, dark mode,
> token Tailwind v4) tetap mengacu ke `AGENTS.md`. File ini adalah lapisan
> keputusan desain (desain sistem) di atasnya.

## 1. Typography

- **Font utama: Google Sans Flex** (variable font — `opsz` 6–144, `wght` 100–1000),
  dimuat dari Google Fonts lewat `@import` di `resources/css/app.css`.
- Token font di `@theme`: `--font-outfit`. Nama token *dipertahankan* (legacy)
  agar class `font-outfit` yang sudah terpakai di seluruh codebase tidak break —
  nilainya sekarang `"Google Sans Flex", sans-serif`. Jangan buat token font baru
  tanpa alasan; ubah nilai token ini saja.
- Skala teks yang tersedia: `text-theme-xs` (12) s.d. `text-theme-xl` (20),
  `text-title-sm` s.d. `text-title-2xl`, dan heading `text-heading-one` s.d. `six`.
  Selalu pakai token ini, jangan hardcode ukuran font arbitrary.
- Weight: pakai utility Tailwind standar (`font-normal`, `font-medium`,
  `font-semibold`, `font-bold`). Body default sudah `font-outfit` di `body`.

## 2. Color

- **Warna utama (primary / brand): `#EA6267`**
- Palet `brand` adalah turunan dari `#EA6267` — shade `brand-500` persis sama
  dengan warna utama. Sumber kebenaran: token `--color-brand-*` di
  `resources/css/app.css` (`@theme`).

  | Token        | Hex       | Pemakaian umum                     |
  |--------------|-----------|------------------------------------|
  | `brand-25`   | `#FBF4F4` | Background paling terang           |
  | `brand-50`   | `#F8EDED` | Background soft, menu/chip aktif   |
  | `brand-100`  | `#F3D8D9` | Background soft lebih kuat, badge  |
  | `brand-200`  | `#EAB9BA` | Border/halus                       |
  | `brand-300`  | `#E89295` | Aksen chart sekunder               |
  | `brand-400`  | `#ED787C` | Teks/ikon brand di dark mode       |
  | `brand-500`  | `#EA6267` | **Warna utama** — CTA, highlight   |
  | `brand-600`  | `#E4353B` | Hover dari brand-500               |
  | `brand-700`  | `#CF1C22` | State lebih kuat                   |
  | `brand-800`  | `#AB171C` |                                      |
  | `brand-900`  | `#871216` |                                      |
  | `brand-950`  | `#4C0A0D` | Paling gelap                       |

- Aturan:
  - Jangan hardcode hex di Blade/`class=""`. Pakai token (`bg-brand-500`,
    `text-brand-600`, dst.) — kecuali file JS chart (lihat bawah).
  - Setiap pemakaian brand wajib punya varian dark mode, mis.
    `bg-brand-50 text-brand-500 dark:bg-brand-500/[0.12] dark:text-brand-400`.
  - Hover CTA utama: `brand-500` → `hover:bg-brand-600`.
  - Jika warna utama berubah lagi: regenerasi seluruh palet `brand-*` dari
    warna baru (500 = warna utama persis), lalu selaraskan hex di chart JS.
  - Chart (ApexCharts/jsVectorMap) di `resources/js/components/chart/**`
    memakai hex literal palet brand — saat ini `#EA6267` (utama) dan
    `#E89295` (brand-300, aksen kedua). Update di sana bila palet berubah.

## 3. Layout & Spacing

- **Shell aplikasi:** sidebar kiri fixed (290px saat expanded / 90px saat
  collapsed, menjadi drawer di bawah breakpoint `xl`), navbar atas sticky,
  area konten `max-w-2xl` dengan padding `p-4 md:p-6` di atas background
  `gray-50` (dark: `gray-900`). Layout ini berasal dari
  `resources/views/layouts/app.blade.php` — halaman baru cukup
  `@extends('layouts.app')`, jangan buat shell sendiri.
- **Ritme vertikal halaman:** urutan section pada dashboard adalah page
  header → stat cards → chart cards → table cards, dengan jarak konsisten
  `space-y-5` / `gap-5` (20px) antar-section.
- **Kartu standar:** `rounded-2xl border border-gray-200 bg-white
  shadow-theme-xs dark:border-gray-800 dark:bg-white/3`, padding konten
  `p-5 sm:p-6` (chart card: `px-5 pt-5 pb-4 sm:px-6 sm:pt-6`).
- **Tabel di dalam kartu:** dibungkus wrapper `overflow-x-auto` dengan
  `min-w` agar bisa di-scroll di layar kecil; box tabel sendiri
  `rounded-xl border` mengikuti garis kartu.
- Breakpoint grid yang dipakai: stat cards `sm:grid-cols-2 xl:grid-cols-4`,
  chart cards `xl:grid-cols-2`.

## 4. Components

Konvensi teknis komponen (Blade, `@props`, dark variant wajib, RTL logical
properties) ada di `AGENTS.md`. Berikut pola komponen standar aplikasi ini:

### Sidebar

- Urutan dari atas: blok branding (monogram kotak `bg-brand-500` berisi
  huruf pertama nama aplikasi + nama aplikasi semibold + tagline kecil
  `text-gray-500`), lalu input search "Cari..." (`<x-ui.input>` dengan ikon
  search, hanya tampil saat sidebar expanded).
- Grup menu dipisah **divider** (`border-t`) dan **label grup sentence-case
  abu-abu** (`text-[13px] text-gray-400`, bukan uppercase). Grup pertama
  (Dashboard) tanpa label.
- Item menu: ikon outline 24px (stroke `currentColor` 1.5) + label
  `text-theme-sm`. Item aktif: `bg-brand-50 text-brand-500` (class template
  `menu-item-active`). Definisi menu ada di
  `App\Helpers\MenuHelper::getMenuGroups()` — nama item adalah lang key
  `sidebar.items.*`, grup `sidebar.groups.*`. Path `#` berarti modulnya
  belum dibangun (placeholder navigasi).
- Tidak ada widget promo di bawah menu.

### Navbar

- Kiri: tombol toggle sidebar ikon panel-left (ghost, tanpa border),
  divider vertikal, lalu badge tenant (kotak `bg-brand-50` teks
  `brand-600` + nama tenant semibold).
- Kanan: pill periode aktif (`rounded-full bg-gray-100 text-xs`, teks dari
  `header.activePeriod`), divider, tombol ikon polos (ghost) untuk tema dan
  notifikasi (notifikasi memakai badge angka `bg-error-500`), terakhir blok
  user: avatar bulat `rounded-full` dengan titik online `bg-success-500`,
  nama semibold + peran `text-brand-500` ukuran xs, dan chevron dropdown.
- Search **tidak** ada di navbar — search ada di sidebar (lihat atas).

### Page Header (Dashboard)

- Kiri: ikon grid + judul halaman (`text-xl font-semibold`), di bawahnya
  subtitle/breadcrumb kecil `text-gray-400`.
- Kanan: tombol bantuan (ghost, ikon lingkaran `?`) dan tombol outline
  "Kostumasi Dashboard" dengan ikon sliders.

### Stat Card

- Lingkaran ikon soft + label berwarna semibold sebaris, nilai besar
  (`text-[32px] font-semibold`) berwarna di bawahnya, caption kecil abu-abu
  dengan ikon info-circle.
- Mapping warna lewat prop `color="brand|success|info|error"` pada komponen
  `x-main.dashboard.admisi.stat-card`: brand = merah muda utama, success =
  hijau, info = biru `blue-light`, error = merah.

### Chart Card

- Judul `text-base font-semibold` + subtitle `text-sm text-gray-400`.
- Pakai pola template: `<div data-dashboard-chart="<nama>"
  data-config="{json}">` di Blade + file JS di
  `resources/js/components/chart/dashboard/<nama>.js` (terdaftar otomatis
  via glob). Warna seri utama `#EA6267`, font chart Google Sans Flex,
  legend di bawah tengah, grid horizontal dashed.

### Table Card

- Header kartu: judul + subtitle, tombol outline kecil "Selengkapnya →"
  di kanan atas.
- Baris header tabel `bg-gray-50`, label kolom yang bisa diurutkan diberi
  ikon sort (arrow-up-down kecil `text-gray-400`).
- Status memakai `<x-ui.badge variant="light" class="rounded-full">` dengan
  mapping: `success` = Diterima / Sudah Registrasi Ulang, `warning` =
  Menunggu Pembayaran, `info` = Ujian Selesai, `gray` + chevron = Baru
  (dropdown status).
- Aksi per baris: tombol outline `icon-xs` (eye biru `blue-light` untuk
  detail, chat untuk WhatsApp) dan tombol ghost icon-xs (titik-tiga untuk
  menu lainnya).

### Kostumasi Dashboard

Semua dashboard berbasis template ini memiliki fitur **Kostumasi Dashboard**
dengan perilaku dan tampilan standar berikut — jangan buat varian lain per
dashboard/project:

- **Masuk/keluar mode:** tombol outline "Kostumasi Dashboard" di page header
  mengaktifkan mode; tombolnya berganti menjadi "Reset" (outline) dan
  "Selesai" (filled brand). "Selesai" hanya mematikan mode — perubahan
  tersimpan otomatis di `localStorage` peramban (key
  `ecampuz-dashboard-layout-v1`: urutan, span, kartu tersembunyi) begitu
  diubah. "Reset" menghapus simpanan dan memuat ulang halaman ke layout
  default.
- **Banner info** biru (`blue-light`) di bawah page header menjelaskan mode
  ini dan bisa ditutup (X) untuk sesi tersebut.
- **Toolbar per kartu** (hanya tampil saat mode aktif; kartu ber-outline
  dashed): segmented control span **1–4 kolom** di kiri, ikon pegangan
  (grip) dan tempat sampah di kanan. Grid dashboard adalah satu grid
  4 kolom (`xl:grid-cols-4`, `sm:grid-cols-2`); span diterapkan via
  `.dashboard-widget[data-span]` di `app.css` — di bawah `xl`, span ≥ 2
  menjadi selebar grid. Span default: stat card 1, chart 2, tabel 4.
- **Drag to reorder:** seret kartu lewat ikon pegangan (HTML5 drag; kartu
  yang diseret miring `rotate-1` dengan shadow terangkat). Urutan baru
  tersimpan otomatis saat drag selesai.
- **Sembunyikan kartu:** ikon sampah menyembunyikan kartu; daftarnya muncul
  di bar "Kartu Tersembunyi" (chip per kartu dengan tombol tampilkan
  kembali). Reset mengembalikan semua kartu.
- **Implementasi:** satu grid berisi widget
  `x-main.dashboard.admisi.widget-shell` (props `id`, `default-span`,
  `title`); state Alpine (mode, drag, span, simpan) ada di
  `pages/dashboard/index.blade.php`. Dashboard lain meniru pola ini:
  bungkus tiap kartu dengan widget-shell, daftarkan `id` + span default di
  state, dan pakai tombol Reset/Selesai yang sama. Setelah span/urutan
  berubah, chart ApexCharts di-refresh (`window resize`) agar menyesuaikan
  lebar barunya.
- Teks UI mode ini lewat lang key `dashboard.customize.*`.

### Dashboard per Role (Multi-Aplikasi) & Popup Biodata

- Setiap aplikasi/role memiliki dashboard sendiri; tujuan setelah login
  ditentukan kolom `users.app` + `users.role` (mapping di `POST /signin`).
  Menu sidebar menyesuaikan role (`MenuHelper::getMenuGroups($role)`) —
  admin tidak melihat menu calon dan sebaliknya. Route dashboard tiap role
  terproteksi `auth` + cek role (403 bila tidak cocok).
- Dashboard calon mahasiswa (`/calon/dashboard`) mengikuti standar yang
  sama: page header kostumasi dan satu grid widget-shell (span default:
  banner biodata & kartu lebar 4, sambutan 3, tagihan 1), dengan state
  kostumasi tersendiri per dashboard di `localStorage`
  (mis. `ecampuz-dashboard-calon-layout-v1`).
- **Popup biodata singkat:** pada login pertama (biodata belum lengkap &
  belum dilewati) modal "Lengkapi Biodata Singkat" muncul otomatis.
  "Lewati" menyimpan `skipped_at` dan memunculkan popover pengingat
  "Biodata Belum Lengkap" (tombol OK menutup); banner "Lengkapi
  biodatamu" tetap tampil di dashboard dan popup bisa dibuka lagi darinya
  kapan saja. "Simpan" memvalidasi server-side, menyimpan ke tabel
  `biodatas`, dan menandai `completed_at` — banner hilang dan popup tidak
  muncul lagi. Email di popup read-only dari akun login.

### Data & Teks

- Semua teks UI lewat `lang/en.json` (`dashboard.*`, `sidebar.*`,
  `header.*`, `login.*`) — jangan hardcode string di Blade.
- Data pada komponen dashboard saat ini adalah data demo yang sama dengan
  desain; saat wiring backend, ganti sumber datanya, bukan struktur
  komponennya.

## 5. Interaction & Motion

<!-- Diisi menyusul: transisi, animasi, feedback hover/focus, loading state. -->

## 6. Accessibility

<!-- Diisi menyusul: kontras, ukuran target sentuh, focus state, aria. -->

## 7. UX Writing & Content

<!-- Diisi menyusul: gaya bahasa label/tombol/pesan error, string UI di lang/en.json. -->

## Standar Halaman Login

Halaman login di template ini adalah **desain standar yang sama untuk semua
project** yang memakai template ini. Jangan buat ulang atau redesain layout
login per project — yang diganti per project hanya branding-nya.

- **Struktur:** background `brand-25`, branding aplikasi di kiri atas, kartu
  login di tengah (tenant → judul & subjudul → tombol Google → pemisah
  "ATAU" → form email), teks versi di bawah kartu.
- **File:** `resources/views/pages/auth/signin.blade.php` (halaman) +
  `resources/views/components/main/auth/login-card.blade.php` (kartu).
  Pakai komponen UI TailAdmin yang sudah ada (`<x-ui.button>`,
  `<x-ui.input>`, `<x-ui.checkbox>`, `<x-ui.label>`) — jangan buat komponen
  form baru untuk login.
- **Perilaku:** tombol "Masuk dengan Email" membuka form email — email, kata
  sandi (toggle lihat/sembunyi), ingatkan saya, lupa kata sandi, dan captcha
  matematika dengan tombol refresh. Captcha diverifikasi di server
  (session, sekali pakai) — lihat poin Auth di bawah.
- **Boleh diganti per project (hanya ini):**
  - String branding di `lang/en.json` grup `login.*` (nama aplikasi, tagline,
    tenant, teks versi, dan copy login lainnya).
  - Aset logo bila ada (saat ini monogram huruf pertama nama aplikasi).
- **Auth & captcha (sudah terhubung):** login memverifikasi kredensial ke
  tabel `users` — kolom `app` menentukan aplikasi/dashboard tujuan setelah
  login (mapping di `POST /signin`, `routes/web.php`), sehingga tiap user
  masuk ke dashboard aplikasinya masing-masing. Daftar kredensial demo per
  aplikasi ada di `README.md`. Dashboard aplikasi terproteksi middleware
  `auth` (guest diarahkan ke `/signin`). Captcha matematika **ber-timer
  30 detik**: bar di bawah soal adalah sisa waktu menjawab (berubah merah
  di 5 detik terakhir); soal otomatis di-reload (`GET /captcha`) saat
  waktu habis atau tombol refresh ditekan, dan jawaban diverifikasi di
  server (session, sekali pakai).
- **Wiring per project (di luar cakupan desain ini):** Google OAuth dan
  halaman reset-password (`/reset-password`).

## Changelog

| Tanggal      | Perubahan                                                                 |
|--------------|---------------------------------------------------------------------------|
| 2026-12-18   | Font Outfit → **Google Sans Flex** (`resources/css/app.css`)              |
| 2026-12-18   | Brand `#465FFF` → **`#EA6267`**; regenerasi palet `brand-25…950` di `@theme` dan warna chart JS diselaraskan |
| 2026-12-18   | Halaman login standar dibuat dari desain eAdmisi (Google + email + captcha) di `/signin`; desain yang sama dipakai ulang di semua project berbasis template ini — hanya branding (`login.*` di `lang/en.json`) yang diganti per project |
| 2026-12-18   | Shell aplikasi (sidebar + navbar) dan halaman Dashboard di `/dashboard` diselaraskan dengan desain eAdmisi; spesifikasi layout, navbar, sidebar, dan pola dashboard (stat card, chart, tabel, badge status) didokumentasikan di §3–§4 |
| 2026-12-18   | Fitur **Kostumasi Dashboard** ditambahkan: mode kostumasi dengan drag-to-reorder, span kartu 1–4 kolom, sembunyikan kartu, Reset/Selesai, dan penyimpanan otomatis di `localStorage`. Semua dashboard berbasis template ini wajib memiliki fitur ini (standar di §4) |
| 2026-12-18   | Auth sungguhan dipasang: login tervalidasi ke tabel `users` (kolom `app` = aplikasi → dashboard tujuan; akun pertama eAdmisi di-seed, kredensial tercatat di `README.md`), dashboard terproteksi middleware `auth`, dan captcha login menjadi ber-timer 30 detik (bar sisa waktu, auto-reload soal, verifikasi server). Tagline sidebar kini truncate rapi + tooltip hover |
| 2026-12-18   | Dashboard role **calon mahasiswa** eAdmisi (`/calon/dashboard`, akun `eadmisi@user.com`) dibuat dari desain: banner progres biodata, kartu sambutan, tagihan kosong, jalur pendaftaran, alur stepper — dengan Kostumasi Dashboard. Popup "Lengkapi Biodata Singkat" muncul pada login pertama (Lewati → popover pengingat; Simpan → tersimpan di tabel `biodatas`). Menu sidebar & header user kini menyesuaikan role (standar di §4) |
