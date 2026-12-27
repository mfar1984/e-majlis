<?php

/*
 | Maklumat jenama dan pakej untuk laman hadapan.
 | Nilai kosong dipaparkan sebagai ruang isian yang jelas supaya tiada
 | maklumat syarikat rekaan yang tersiar.
 */
return [
    'name' => env('SITE_NAME', 'e-majlis'),

    'company' => env('SITE_COMPANY'),
    'ssm' => env('SITE_SSM'),
    'address' => env('SITE_ADDRESS'),
    'email' => env('SITE_EMAIL'),
    'whatsapp' => env('SITE_WHATSAPP'), // format antarabangsa tanpa +, cth: 60123456789
    'hours' => env('SITE_HOURS'),
    'tiktok' => env('SITE_TIKTOK'),
    'instagram' => env('SITE_INSTAGRAM'),

    // Kod => [awalan URL, atribut lang, label suis bahasa]
    'locales' => [
        'ms' => ['prefix' => '', 'html' => 'ms', 'label' => 'BM', 'name' => 'Bahasa Melayu', 'og' => 'ms_MY'],
        'en' => ['prefix' => 'en', 'html' => 'en', 'label' => 'EN', 'name' => 'English', 'og' => 'en_US'],
        'zh' => ['prefix' => 'zh', 'html' => 'zh-Hans', 'label' => '中文', 'name' => '中文', 'og' => 'zh_CN'],
    ],

    // Laluan blueprint yang belum dibina. Buang daripada senarai apabila halamannya siap.
    'upcoming' => [
        'korporat' => 'nav.corporate',
        'rakan-niaga' => 'footer.partner',
        'tempah' => 'nav.create',
        'semak-tempahan' => 'footer.lookup',
        'terma-syarat' => 'footer.terms',
        'polisi-privasi' => 'footer.privacy',
        'polisi-bayaran-balik' => 'footer.refund',
        'hubungi' => 'footer.contact',
        'log-masuk' => 'nav.login',
    ],

    // Harga dalam RM. Isi 'was' hanya jika harga itu pernah benar-benar dikenakan.
    'plans' => [
        'basic' => ['price' => 99, 'was' => null, 'route' => 'tempah', 'featured' => true, 'features' => 5],
        'double' => ['price' => 149, 'was' => null, 'route' => 'tempah', 'featured' => false, 'features' => 5],
        'corporate' => ['price' => 499, 'was' => null, 'route' => 'korporat', 'featured' => false, 'features' => 5],
    ],

    'payments' => ['FPX', 'DuitNow QR', 'Visa', 'Mastercard', 'TNG eWallet', 'GrabPay', 'ShopeePay'],

    // Testimoni sebenar sahaja: ['name' => '', 'event' => '', 'quote' => '', 'image' => 'meja']
    // Seksyen testimoni disembunyikan selagi senarai ini kosong.
    'testimonials' => [],

    // Gambar contoh, Flickr CC BY 2.0. Ganti dengan gambar sendiri sebelum pelancaran.
    'credits' => json_decode(file_get_contents(resource_path('data/image-credits.json')), true),
];
