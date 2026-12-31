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
- **Tabel di dalam kartu:** untuk halaman list data gunakan **Standar Halaman
  List Data (Tabel Infinite Scroll)** di bawah (area scroll sendiri + header
  sticky). Tabel statis biasa tetap boleh memakai wrapper `overflow-x-auto`
  dengan `min-w` agar bisa di-scroll di layar kecil; box tabel sendiri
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
- **Tidak ada menu “Semua Aplikasi” di sidebar modul manapun** (termasuk modul
  baru): perpindahan antar-aplikasi cukup lewat app switcher di samping logo
  brand dan halaman showcase `/apps` — jangan tambahkan item
  `sidebar.items.allApps` ke group menu modul mana pun.
- Item menu: ikon outline 24px (stroke `currentColor` 1.5) + label
  `text-theme-sm`. Item aktif: `bg-brand-50 text-brand-500` (class template
  `menu-item-active`). **Indent submenu universal `ms-6`** pada `<ul>` submenu
  di `layouts/sidebar.blade.php` — jangan kembalikan ke indent lama
  (`ltr:ml-9 rtl:mr-9`) yang terlalu menjorok ke kanan; satu tempat ini
  berlaku untuk semua modul/role. Definisi menu ada di
  `App\Helpers\MenuHelper::getMenuGroups()` — nama item adalah lang key
  `sidebar.items.*`, grup `sidebar.groups.*`. Path `#` berarti modulnya
  belum dibangun (placeholder navigasi).
- **Label menu & submenu selalu ter-truncate dengan tooltip** (standar semua
  halaman/modul): teks dibungkus `<x-ui.tooltip>` berisi span
  `block min-w-0 truncate` (di dalam container `flex min-w-0 flex-1`), tooltip
  hanya muncul bila teks benar-benar terpotong dan menampilkan teks lengkap.
  Berlaku untuk label menu utama, submenu bertingkat, brand sidebar, dan item
  app switcher. Brand aplikasi mengikuti modul dari path —
  `MenuHelper::currentModule()` / `currentModuleKey()` — jangan hardcode
  nama modul per layout.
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
- Kanan: **ikon bantuan** (ghost, ikon lingkaran `?`/info) di **samping kiri
  tombol aksi** — wajib membuka tur halaman (lihat *Help Tutorial Halaman*),
  lalu tombol outline "Kostumasi Dashboard" dengan ikon sliders.

### Help Tutorial Halaman (Tour Terpandu)

- **Ikon bantuan di samping kiri tombol aksi page header adalah tombol
  trigger tutorial/guided tour** untuk mengarahkan user memakai halaman atau
  menu terkait — bukan tombol dekoratif. Selalu render lewat
  `<x-common.help-tour />` (tombol ghost `icon-sm`, ikon `info-circle`,
  `aria-label`/`title` "Bantuan"); letaknya tepat di kiri tombol aksi utama
  (Tambah / Kostumasi Dashboard).
- Engine tour ada di `resources/js/ui/tour.js` (diinisialisasi `initTour()` di
  `resources/js/app.js`) — ringan, **tanpa dependency eksternal**, setara
  driver.js. Jangan menambah library tour baru.
- Langkah tutorial ditandai pada elemen yang disorot dengan atribut:
  `data-tour-step`, `data-tour-title="..."`, `data-tour-desc="..."`, opsional
  `data-tour-placement="top|bottom|left|right"`. Urutan mengikuti urutan DOM;
  elemen tersembunyi (`x-show`) dilewati otomatis. Semua teks langkah lewat
  `lang/en.json` grup `tour.*`.
- Perilaku baku: menyorot target (overlay gelap + ring `brand`), popover berisi
  label langkah ("Langkah X dari Y"), judul, deskripsi, tombol
  Sebelumnya/Lanjut — tombol terakhir berlabel "Selesai" — dan tombol tutup X;
  keyboard `Esc` menutup, panah kiri/kanan berpindah langkah; klik overlay
  menutup; target di-scroll ke tengah; posisi mengikuti target saat
  scroll/resize.
- Minimal langkah tiap halaman: tujuan halaman (header) → tombol aksi utama
  (Tambah / Kostumasi Dashboard) → area kerja utama (toolbar/filter/daftar
  data atau grid kartu). Halaman/menu baru yang memiliki tombol aksi di page
  header wajib menambahkan `<x-common.help-tour />` beserta langkah tour-nya.
- Acuan: halaman Periode & Program Studi (list) dan dashboard
  eAdmisi/eSPMI/ePembayaran/calon.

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

### Placeholder Input, Textarea, dan Pencarian

- **Input & textarea (form aplikasi):** placeholder selalu
  `"Masukkan [nama_label]"` — cukup itu, tanpa contoh nilai atau instruksi
  tambahan (detail format/hint ditaruh di teks hint di bawah field). Contoh:
  field berlabel "Alamat" → `placeholder="Masukkan Alamat"`; "Kode Program
  Studi" → `"Masukkan Kode Program Studi"`. Field opsional tetap memakai
  `"Masukkan [nama_label]"`; status opsional dijelaskan di label/hint, bukan
  di placeholder.
- **Select / combobox:** placeholder pilihan memakai `"Pilih [nama_label]"`
  (mis. "Pilih Jenjang Akademik") — bukan "Masukkan ...".
- **Pencarian datatable / halaman list data:** placeholder search **cukup
  `"Cari data..."`** (dengan tiga titik). Jangan menuliskan daftar kolom yang
  bisa dicari atau variasi lain. Search sidebar ("Cari...") dan showcase modul
  ("Cari modul...") bukan datatable sehingga tidak terkena aturan ini.
- **Pengecualian:** halaman demo template (Form Elements, Calendar, Signup)
  boleh mempertahankan placeholder contoh/format demo; semua halaman aplikasi
  mengikuti aturan di atas. Semua teks placeholder lewat `lang/en.json` (key
  `*.Placeholder` / `*.searchPlaceholder`), bukan hardcode di Blade.

### Form Complexity-Based Pattern (tambah & ubah data)

**Aturan utama:** pilih medium form *sebelum* menulis Blade, berdasarkan
kompleksitasnya — bukan berdasarkan kebiasaan modul sebelumnya. **Medium
Detail Data mengikuti medium form Tambah Datanya**: form modal → Detail modal;
form new page → Detail new page (`/<modul>/<id>`, route `<modul>.show`) dengan
layout section yang sama seperti form tambahnya (label–data Profile
per-section, footer Kembali/Ubah). Jangan campur (form new page tetapi detail
modal, atau sebaliknya) kecuali ada alasan UX tertulis di modul tersebut.

| Kompleksitas | Medium | Kapan dipakai |
|--------------|--------|---------------|
| **Sederhana** | **Modal** | Satu urusan kecil dalam satu layar: ≤ 6 field, 1 bagian logis, semua field terlihat sekaligus tanpa scroll/wizard, tidak ada relasi/data dinamis antar-field. Contoh acuan: form **Periode** (3 field: tahun akademik, semester, aktif). |
| **Kompleks** | **New page** (`/create`, `/edit`) | > 6 field, atau terbagi ≥ 2 section logis, atau butuh grid multi-kolom, hint/error per field yang panjang, upload/relasi dinamis, validasi bersyarat antar-field, atau draft perlu ditinggalkan/dilanjutkan. Contoh acuan: form **Program Studi** (10 field dalam 3 section: Kode & Label, Identitas, Status & Pengaturan). |

Aturan penentu (bila salah satu terpenuhi → new page):

1. Jumlah field **> 6**, atau form terpecah menjadi **≥ 2 section** dengan judul pemisah.
2. Ada field yang bergantung pada field lain (cascading/conditional), upload file,
   repeater/relasi, atau pencarian data eksternal.
3. Modal harus di-scroll vertikal di layar tipikal (≤ 1280×720) untuk mencapai
   tombol Simpan, atau kontennya melebihi `max-w-3xl`.
4. Form perlu URL yang bisa dibagikan/di-bookmark, tombol Back, atau alur
   multi-step/wizard.

Rationale UX (best practice):

- Modal unggul untuk tugas cepat dan terfokus: konteks list data tetap terlihat,
  selesai dalam 1 layar, risiko kehilangan konteks rendah. Modal yang terlalu
  panjang justru buruk — terpotong, sulit dipindai, rawan salah klik overlay.
- New page unggul untuk form panjang: ruang lega untuk section/grid, error dan
  hint terbaca, pengguna bisa berpindah antar-field tanpa kehilangan posisi,
  dan URL-nya bisa dibagikan/di-refresh tanpa kehilangan alur.
- Jangan buat pengecualian per modul: bila sebuah form melewati ambang di atas,
  ia **wajib** new page; bila di bawahnya, **wajib** modal. Tambah field ke form
  modal yang sudah ada wajib dievaluasi ulang terhadap ambang ini.

**Standar modal (form sederhana)** — berlaku seperti modal lain di list data:

- Lebar `max-w-md` (maks. `max-w-lg` untuk 2 kolom pendek), overlay `bg-gray-900/50`,
  `role="dialog"`, tutup dengan `Esc`/klik overlay/tombol X; footer hanya Batal +
  Simpan (tanpa tombol Tutup bila X sudah ada). Error per field dari respons 422,
  tombol simpan disabled + label “Menyimpan…” saat proses, tutup hanya setelah sukses.

**Standar new page (form kompleks)** — ikuti pola halaman create/edit standar:

- Route `GET /<modul>/create` dan `GET /<modul>/<id>/edit` (nama route
  `<modul>.create` / `<modul>.edit`); submit tetap ke endpoint JSON yang sama
  (`POST` untuk create, `PUT` untuk edit) atau form POST biasa bila tidak ada
  endpoint JSON — jangan duplikasi logika validasi, validasi tetap satu tempat
  di controller/FormRequest.
- Struktur: `@extends('layouts.app')` → page-header (judul “Tambah …”/“Ubah …” +
  breadcrumb ke list) → satu kartu form (`rounded-2xl border … p-5 sm:p-6`)
  berisi section berjudul dengan pemisah dashed, grid field
  `sm:grid-cols-2 lg:grid-cols-3`, hint kecil di bawah field, error per field
  di bawahnya, dan footer kartu (Batal → kembali ke list, Simpan) yang
  menempel di batas bawah kartu.
- **Grid field form maksimal 3 kolom per baris** (standar semua form tambah/
  ubah data, termasuk yang detailnya new page): pola resminya
  `grid gap-4 sm:grid-cols-2 lg:grid-cols-3` — 1 kolom di mobile, 2 kolom di
  `sm`, **maksimal 3 kolom** di `lg` ke atas. Jangan naikkan ke 4 kolom
  (`xl:grid-cols-4`) untuk field form: label + hint + error per field butuh
  lebar baca yang cukup dan ritme baca konsisten antar-section. Field yang
  memang butuh lebar penuh (textarea/editor/repeater) memakai `sm:col-span-2
  lg:col-span-3` pada cell-nya, bukan menambah kolom grid. Aturan ini hanya
  untuk **field form** — grid dashboard/stat-card/showcase tetap
  `sm:grid-cols-2 xl:grid-cols-4` seperti sebelumnya.
- State form Alpine (`form`, `formErrors`, `formSaving`) hidup di halaman form
  (bukan di scope list data); field pertama fokus otomatis. Setelah sukses:
  redirect ke halaman list dengan toast sukses. Tombol “Tambah”/“Ubah” di list
  data menjadi link ke halaman ini (bukan membuka modal).
- Semua string lewat `lang/en.json` (`<modul>.form.*`, `<modul>.createTitle`,
  `<modul>.editTitle`), warna memakai token tema + varian `dark:`, arah memakai
  properti logis (`ms-`/`me-`, `start-`/`end-`, `text-start`) agar RTL benar.
- **Select memakai komponen combobox** (`<x-ui.combobox>` + `input`/`content`/
  `item`/`empty`, perilaku `uiCombobox` di `resources/js/ui/combobox.js`) —
  **bukan `<select>` native** — untuk semua dropdown pilihan di halaman
  aplikasi (form tambah/ubah, modal, filter dashboard). Ikat pilihan lewat
  event `@change` ke state Alpine induk (`form.*`, filter, dll.); untuk form
  POST biasa tambahkan `<input type="hidden" name="…" x-model="…">` sepasangnya.
  `<select>` native hanya untuk halaman demo form-elements.

**Acuan implementasi:** Periode = modal sederhana + detail modal
(`components/main/eadmisi/periode/form-modal.blade.php`,
`detail-modal.blade.php`); Program Studi = new page kompleks
(`pages/eadmisi/program-studi/form.blade.php` untuk create/edit via
`ProgramStudiController@create/@edit`, field bersama di
`components/main/eadmisi/program-studi/form-fields.blade.php`) + detail new page
(`show.blade.php`, field di `detail-fields.blade.php`; shell section bersama
`form-section.blade.php` agar layout form dan detail selalu identik).

## Standar Halaman List Data (Tabel Infinite Scroll)

Semua halaman list data (menu/modul baru) mengikuti pola halaman **Periode**
(`resources/views/pages/eadmisi/periode.blade.php`, komponen di
`resources/views/components/main/eadmisi/periode/`, logika di
`resources/js/components/periode-table.js`). Jangan membuat varian layout
sendiri per modul — ganti label, kolom, field modal, dan endpoint saja.

### Struktur halaman

1. `@extends('layouts.app')`, konten dibungkus satu `<div x-data="<modul>Table">`
   (plus atribut `data-*` berisi URL route dan string i18n) dengan `space-y-5`
   agar page header, kartu tabel, modal, dan toast berbagi satu scope Alpine.
2. **Page header**: judul + breadcrumb/subtitle + tombol utama "Tambah" di
   kanan; di kiri tombol Tambah ada ikon bantuan `<x-common.help-tour />` yang
   membuka tutorial halaman (lihat *Help Tutorial Halaman*).
3. **Kartu tabel** (`rounded-2xl border border-gray-200 bg-white p-4 shadow-theme-xs
   sm:p-5 dark:border-gray-800 dark:bg-white/3`): toolbar → baris info jumlah
   data → area tabel scroll → sentinel.
4. **Modal** (form tambah/ubah, detail, konfirmasi hapus, konfirmasi mass
   delete) dirender setelah kartu tabel, tetap di dalam scope `x-data`.
5. **Mass action bar** + **toast** notifikasi di akhir halaman.

### Toolbar dan info data

- Toolbar satu baris wrap: search input dengan ikon (debounce ±400ms), dropdown
  Filter (semua filter di dalam satu menu, item terpilih diberi ikon centang dan
  titik indikator saat filter aktif, ada "Atur Ulang Filter"), dropdown Kolom
  (toggle visibilitas kolom dengan checkbox), lalu tombol ikon outline Unduh CSV
  dan Cetak di ujung kanan (`ms-auto`).
- **Filter dengan opsi banyak memakai combobox**: dropdown Filter di atas
  cocok untuk grup berisi sedikit opsi (patokan ≤ ±8 opsi per grup, mis.
  status/periode). Bila opsi sebuah dimensi filter banyak atau berpotensi
  tumbuh terus (mis. daftar program studi, fakultas, atau angkatan lintas
  tahun), render dimensinya sebagai `<x-ui.combobox>` searchable di dalam
  menu Filter — placeholder `"Pilih [nama_label]"`, opsi pertama
  "Semua …", pilihan diikat lewat `@change` ke state filter
  (mis. `fakultasFilter`) lalu `reset()` ke halaman/batch pertama, dan
  "Atur Ulang Filter" mengembalikan combobox ke "Semua …". Jangan me-render
  daftar panjang sebagai `dropdown-menu.item` (menu jadi sangat panjang dan
  sulit dipindai). Pakai komponen combobox yang sudah ada
  (`resources/js/ui/combobox.js`, konten teleport-forward) — tanpa library
  baru. Filter yang opsinya masih sedikit tetap memakai pola dropdown-menu
  di atas; jangan paksa combobox tanpa kebutuhan.
- **Baris info jumlah data wajib di atas tabel** (bukan di bawah): kiri
  "Menampilkan n dari n data" (`showing`), kanan indikator loading spinner saat
  memuat batch berikutnya dan "Semua data sudah ditampilkan" saat `hasMore`
  habis. Keduanya `print:hidden`.

### Tabel, sticky header, dan infinite scroll

- Area tabel: `<div x-ref="tableScroll" class="max-h-[calc(100vh-19rem)]
  min-h-80 overflow-auto rounded-xl border border-gray-200 dark:border-gray-800
  print:max-h-none print:overflow-visible">`; tabel di dalamnya `w-full
  min-w-[720px] text-sm`.
- **Header sticky**: `<thead class="sticky top-0 z-10 bg-gray-50
  dark:bg-gray-800 print:static">`, sel header memakai `border-b` dan latar
  **solid/opaque** agar baris yang lewat di belakang tidak tembus.
- **Infinite scroll murni tanpa tombol muat manual**: server memaginasi per
  **10 data** (`PER_PAGE = 10`, meta `current_page`/`last_page`/`has_more`),
  klien menambahkan batch saat sentinel `<div x-ref="sentinel" class="h-px">`
  di **dalam area scroll** mendekati bawah. `IntersectionObserver` memakai
  `tableScroll` sebagai `root` dengan `rootMargin: '320px 0px'`, ditambah
  pengecekan `sentinelInRange()` terhadap kotak container untuk melanjutkan
  batch bila sentinel masih terjangkau. Saat search/filter/sort berubah, reset
  ke batch pertama.
- **Kolom baku**: checkbox pilih semua → No → Aksi → kolom data. Header kolom
  yang bisa diurutkan punya tombol sort full-cell dengan ikon panah aktif dan
  ikon sort abu-abu saat tidak aktif.
- **Aksi baris**: tombol outline `icon-xs` berwarna `blue-light` dengan ikon
  mata untuk buka Detail, plus tombol outline `icon-xs` titik-tiga yang membuka
  dropdown berisi Detail, Ubah, aksi khusus data (mis. "Jadikan Aktif"),
  separator, lalu Hapus bergaya destructive.
- **Mass action**: centang baris (atau pilih semua yang sudah dimuat) memunculkan
  bar aksi berisi jumlah terpilih, tombol aksi massal (mis. Hapus Terpilih),
  dan Batalkan Pilihan. Aksi massal tetap tunduk pada aturan server (mis. data
  aktif tidak ikut terhapus dan dilaporkan sebagai dilewati).
- Baris skeleton saat batch pertama dimuat, keadaan kosong (ikon dalam lingkaran
  + judul + deskripsi), dan keadaan galat dengan tombol Coba Lagi wajib ada.
- **Varian read-only (data ditarik dari modul lain)** — bila sebuah halaman list
  hanya menampilkan data yang bersumber dari modul/app lain (mis. Mahasiswa
  ePembayaran yang datanya berasal dari eAdmisi), layout dan toolbarnya tetap
  persis standar ini (search "Cari data...", Filter, Kolom, Unduh CSV, Cetak,
  info jumlah data, sticky header, pagination per preferensi), **tanpa**
  penambahan data apa pun: tidak ada tombol Tambah di page header (hanya ikon
  bantuan `<x-common.help-tour />`), tidak ada kolom checkbox, mass action,
  modal form, maupun konfirmasi hapus. Kolom "Aksi" hanya berisi tombol mata
  Detail (mengikuti preferensi `rowActions`). Medium detail-nya mengikuti
  ambang Form Complexity-Based Pattern (§4): field > 6 / ≥ 2 section memakai
  **new page** (`/<modul>/<id>`, route `<modul>.show`) berisi section
  label–data Profile dengan grid maksimal 3 kolom dan footer hanya
  Tutup/Kembali ke list (tanpa Ubah, karena datanya read-only); field ≤ 6
  dalam 1 section tetap memakai modal detail. Endpoint list-nya hanya
  `index` + `data` (search/filter/sort/pagination + `per_page=all` untuk
  ekspor) — acuan: Mahasiswa ePembayaran (`/epembayaran/akademik/mahasiswa`).
  Bila seluruh field sudah tampil penuh di tabel (≤ 6 field, mis. Fakultas
  ePembayaran hanya Kode & Nama, Program Studi ePembayaran hanya Kode, Nama,
  Fakultas, Status), tidak ada kolom Aksi maupun detail sama sekali — acuan
  kedua: Fakultas (`/epembayaran/akademik/fakultas`), Program Studi
  ePembayaran (`/epembayaran/akademik/program-studi`), dan Jenjang
  (`/epembayaran/akademik/jenjang`).

### Modal, feedback, dan detail

- Semua modal: overlay `bg-gray-900/50`, `role="dialog"`, `aria-modal="true"`,
  tutup dengan `Esc` dan klik overlay, atribut `x-cloak` + transisi, dark mode.
- Header modal berisi judul + ikon silang (X) untuk menutup. **Jangan tampilkan
  tombol "Tutup" di footer bila ikon X sudah ada** — footer kanan hanya untuk
  aksi utama (mis. "Ubah" pada modal detail, "Simpan" pada form).
- **Modal Detail** memakai format label–data halaman Profile: label kecil
  `text-gray-500` di atas, nilai `font-medium` di bawah, tata letak vertikal,
  tanpa kotak; tampilkan field yang relevan saja (mis. Tahun Akademik, Periode
  Semester, Status). Tombol "Ubah" di footer kanan menutup detail lalu membuka
  modal form edit.
- Form tambah/ubah: validasi error per field dari respons 422, state tombol
  simpan (disabled + label "Menyimpan..."), tutup hanya setelah sukses.
- Konfirmasi hapus: sebutkan data yang akan dihapus dan sifat permanen; tampilkan
  error server (mis. data aktif tidak boleh dihapus) di dalam modal.
- Toast sukses/galat di kanan bawah (`fixed bottom-5 end-5`), hilang otomatis
  ±3,5 detik.
- Semua string UI lewat `lang/en.json` (`<modul>.*`), semua warna memakai token
  tema + varian `dark:`, dan arah memakai properti logis (`ms-`/`me-`, `start-`/
  `end-`) agar RTL tetap benar.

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
| 2026-12-18   | **Standar Halaman List Data (Tabel Infinite Scroll)** ditetapkan dari halaman Periode: toolbar + info jumlah data di atas tabel, area scroll sendiri dengan header sticky, infinite scroll 10 data/batch tanpa tombol manual, aksi baris & mass action, modal detail label–data, serta toast feedback. Wajib dipakai untuk semua halaman list data menu/modul baru |
| 2026-12-30   | **Form Complexity-Based Pattern** ditetapkan: form sederhana (≤ 6 field, 1 bagian) memakai modal (acuan Periode), form kompleks (> 6 field / ≥ 2 section / dinamis) memakai new page `/create` & `/edit` (acuan Program Studi, dipindah dari modal ke halaman). Aturan & standar kedua medium ada di §4 |
| 2026-12-30   | **Grid field form maksimal 3 kolom per baris** (`sm:grid-cols-2 lg:grid-cols-3`) ditetapkan sebagai standar semua form tambah/ubah (acuan Program Studi `/create`); section Status & Pengaturan diturunkan dari `xl:grid-cols-4` ke pola 3 kolom yang sama. Grid dashboard/showcase tidak berubah |
| 2026-12-31   | **Help Tutorial Halaman** ditetapkan: ikon bantuan di kiri tombol aksi page header (komponen `<x-common.help-tour />`) wajib membuka tour terpandu halaman/menu terkait via engine in-project `resources/js/ui/tour.js` (tanpa dependency eksternal); langkah ditandai `data-tour-step` + `data-tour-title` + `data-tour-desc`. Diterapkan di list Periode & Program Studi serta dashboard eAdmisi/eSPMI/ePembayaran/calon |
| 2026-12-31   | **Standar placeholder** ditetapkan (§7): input/textarea `"Masukkan [nama_label]"`, select/combobox `"Pilih [nama_label]"`, dan pencarian datatable cukup `"Cari data..."`. Placeholder Program Studi, Periode (semester), profil, dan pencarian tabel diselaraskan |
| 2026-12-31   | Halaman **Mahasiswa ePembayaran** (Akademik -> Mahasiswa, `/epembayaran/akademik/mahasiswa`) dibuat mengikuti Standar Halaman List Data sebagai varian read-only: data 10 mahasiswa sesuai lampiran (NIM, no tes, no pendaftaran, nama+status/periode, program studi+jenjang/fakultas, gelombang/jalur, waktu kuliah, UKT), tanpa tombol Tambah/checkbox/mass action karena sumber data dari eAdmisi. Varian read-only ini didokumentasikan di § Standar Halaman List Data |
| 2026-12-31   | Mahasiswa ePembayaran: nama data sampel dibuat realistis, default kolom tampil mengikuti menu Kolom bawaan (NIM, Nama, Program Studi, Gelombang/Jalur Masuk, UKT tampil; No Tes, No Pendaftaran, Waktu Kuliah tersembunyi), dan detail modal diganti **halaman detail new page** (`/epembayaran/akademik/mahasiswa/{id}`) per Form Complexity-Based Pattern (field > 6, 3 section label–data, footer Tutup tanpa Ubah) |
| 2026-12-31   | Halaman **Fakultas ePembayaran** (Akademik -> Fakultas, `/epembayaran/akademik/fakultas`) dibuat sebagai varian read-only sederhana (2 data: PUSAT & FAKULTAS AGAMA ISLAM): tanpa Tambah/Aksi/detail karena hanya Kode & Nama yang tampil penuh di tabel, tanpa dropdown Filter karena tidak ada dimensi filter |
| 2026-12-31   | Halaman **Program Studi ePembayaran** (Akademik -> Program Studi, `/epembayaran/akademik/program-studi`) dibuat sebagai varian read-only (4 data: kode 37/38/8/39, nama, fakultas, status Aktif) memakai tabel replika `epembayaran_program_studis` terpisah dari CRUD Program Studi eAdmisi; dengan Filter status+fakultas, tanpa Tambah/Aksi/detail |
| 2026-12-31   | Halaman **Jenjang ePembayaran** (Akademik -> Jenjang, `/epembayaran/akademik/jenjang`) dibuat sebagai varian read-only sederhana (10 jenjang: D3 s.d. Sp-1), pola sama persis dengan Fakultas — tanpa Tambah/Filter/Aksi/detail |
| 2026-12-31   | Halaman **Tarif per Angkatan ePembayaran** (Pengaturan -> Tarif & Potongan, `/epembayaran/pengaturan/tarif-per-angkatan`) dibuat sebagai halaman kelola (bukan read-only): form kompleks 10 field / 3 section memakai new page create/edit + detail new page per Form Complexity-Based Pattern; tombol Hapus massal di samping Tambah pada sistem asal diabaikan sehingga tidak ada checkbox/mass action/endpoint hapus |
| 2026-12-31   | Tarif per Angkatan: kolom **Program Studi** dan **Waktu Kuliah** kini default tersembunyi (tetap bisa ditampilkan lewat menu Kolom) |
| 2026-12-31   | Indent submenu sidebar diperkecil universal menjadi `ms-6` (sebelumnya `ltr:ml-9 rtl:mr-9`) agar submenu semua modul tidak terlalu menjorok ke kanan |
| 2026-12-31   | **Aturan Filter combobox** ditetapkan (§ Standar Halaman List Data): dimensi filter dengan opsi banyak/bertumbuh memakai `<x-ui.combobox>` searchable di dalam menu Filter; dropdown-menu tetap untuk opsi sedikit (≤ ±8 per grup) |
