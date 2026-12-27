# e-majlis

Kamera tetamu dan album majlis. Repositori ini mengandungi laman utama dalam BM, English dan 中文, serta panel admin di `/admin`.

Laravel 13 (PHP 8.3 ke atas) dan Vite. Laman utama: Blade, Tailwind CSS 4 dan Alpine.js. Panel admin: React, TypeScript dan Inertia.

## Jalankan di komputer

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Ujian: `php artisan test`. Semakan TypeScript: `npm run types`.

## Panel admin

Daftarkan Administrator pertama, kemudian buka pautan yang dipaparkan untuk memilih kata laluan:

```sh
php artisan admin:create
```

Arahan yang sama dengan e-mel yang sama memulihkan akses jika Administrator terlupa kata laluan.

- Bahasa lalai ialah English. Setiap staf boleh memilih BM.
- Akaun staf (`staff`) berasingan daripada akaun pelanggan (`users`).
- Menu, tab dan matrix kebenaran datang daripada `config/admin.php`. Tukar `ready` kepada `true` apabila sesuatu modul siap.
- Settings dan Integrations disimpan dalam jadual `settings` dan mengatasi nilai `.env` melalui `app/Support/Settings.php`. Kod lain hanya membaca `config()`.
- Kunci CHIP, R2, SMTP dan WhatsApp disulitkan dengan `APP_KEY`. Jika `APP_KEY` ditukar, kunci itu perlu dimasukkan semula.
- `storage/app/private/settings.json` ialah salinan jadual `settings` supaya laman utama tidak memerlukan pangkalan data. Padam fail itu selepas memulihkan pangkalan data daripada sandaran, dan ia dibina semula.
- Kad dan tema yang diubah dalam panel disimpan dalam `public/koleksi-kad-panel/` (tidak masuk git) dan mengatasi `public/koleksi-kad/`. Folder ini perlu disandarkan bersama pangkalan data.
- Setiap laluan dalam `routes/admin.php` menyemak kebenaran di pelayan melalui `can.do:modul.tindakan`.
- Setiap perubahan data mesti direkodkan dengan `App\Support\Audit`.

## Di mana mengubah apa

| Perkara | Fail |
| :--- | :--- |
| Teks tiga bahasa | `lang/ms.json`, `lang/en.json`, `lang/zh.json` |
| Kad digital: reka bentuk, harga dan warna | `public/koleksi-kad/`, lihat [README](public/koleksi-kad/README.md) |
| Nama sistem kamera | `camera.name` dalam `lang/*.json` |
| Harga pakej kamera, kaedah bayaran, testimoni | `config/site.php` |
| Nama syarikat, SSM, alamat, WhatsApp | `SITE_*` dalam `.env` |
| Seksyen laman utama | `resources/views/components/marketing/` |
| Warna, fon dan animasi | `resources/css/app.css` |
| Kamera demo dan interaksi | `resources/js/` |
| Laluan awam | `routes/marketing.php` |
| Panel admin: skrin, rupa dan teks | `resources/js/admin/`, `resources/css/admin.css`, `lang/{en,ms}/admin.php` |

Maklumat syarikat yang kosong dipaparkan dalam kurungan siku, contohnya `[No. SSM]`.

## Belum siap

- Panel admin: log masuk, Settings, Integrations, Users, Roles dan Logs sudah berfungsi. Menu lain masih menunjukkan apa yang akan dibina.
- E-mel belum disambungkan, jadi pautan jemputan staf perlu disalin dan dihantar sendiri.
- Ringkasan tempahan kad belum menghantar apa-apa. Akaun, bayaran CHIP dan tetapan harga di backend belum dibina.
- Halaman tempahan, korporat, rakan niaga, semakan tempahan, hubungi dan polisi masih halaman "sedang disediakan" (`site.upcoming`).
- Nota suara hanya paparan contoh. Rakaman sebenar belum ada.
- Babak hero ialah animasi, menunggu video sebenar.
- Gambar ialah contoh daripada Flickr (CC BY 2.0, kredit di kaki laman). Ganti sebelum pelancaran.
- Testimoni disembunyikan sehingga ada yang sebenar.

## cPanel

Tetapkan document root domain kepada folder `public`. `public/build` tidak disimpan dalam Git, jadi jalankan `npm run build` di pelayan atau muat naik folder itu selepas membinanya.
Selepas mengubah `.env`, jalankan `php artisan optimize`.
Jalankan `php artisan migrate --force` selepas setiap kemas kini, dan gunakan `SESSION_SECURE_COOKIE=true` apabila domain sudah HTTPS.
Jika domain melalui proksi Cloudflare, tetapkan proksi dipercayai dahulu (`trustProxies` dalam `bootstrap/app.php`), supaya log dan had log masuk melihat IP sebenar.
