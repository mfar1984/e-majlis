# e-majlis

Kamera tetamu dan album majlis. Buat masa ini repositori ini mengandungi laman utama dalam BM, English dan 中文.

Laravel 13 (PHP 8.3 ke atas), Blade, Tailwind CSS 4, Alpine.js dan Vite.

## Jalankan di komputer

```sh
composer install
npm install
cp .env.example .env
php artisan key:generate
npm run build
php artisan serve
```

Ujian: `php artisan test`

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

Maklumat syarikat yang kosong dipaparkan dalam kurungan siku, contohnya `[No. SSM]`.

## Belum siap

- Ringkasan tempahan kad belum menghantar apa-apa. Akaun, bayaran CHIP dan tetapan harga di backend belum dibina.
- Halaman tempahan, korporat, rakan niaga, semakan tempahan, hubungi dan polisi masih halaman "sedang disediakan" (`site.upcoming`).
- Nota suara hanya paparan contoh. Rakaman sebenar belum ada.
- Babak hero ialah animasi, menunggu video sebenar.
- Gambar ialah contoh daripada Flickr (CC BY 2.0, kredit di kaki laman). Ganti sebelum pelancaran.
- Testimoni disembunyikan sehingga ada yang sebenar.

## cPanel

Tetapkan document root domain kepada folder `public`. `public/build` tidak disimpan dalam Git, jadi jalankan `npm run build` di pelayan atau muat naik folder itu selepas membinanya.
Selepas mengubah `.env`, jalankan `php artisan optimize`.
