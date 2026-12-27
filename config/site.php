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

    // Jenis majlis di hero. Warnanya mengubah latar, kad dan taburan hero. Butang laman kekal terracotta.
    'events' => [
        'wedding' => ['accent' => '#B85D3B', 'soft' => '#EFCDBD', 'shape' => 'petal', 'main' => 'merenjis', 'focus' => '78% 50%', 'shot' => 'akad', 'side' => 'tabur'],
        'engagement' => ['accent' => '#A8475F', 'soft' => '#F0CBD2', 'shape' => 'petal', 'main' => 'sarung', 'focus' => '28% 0%', 'shot' => 'cincin', 'side' => 'tangan'],
        'aqiqah' => ['accent' => '#4A6741', 'soft' => '#CFDDC4', 'shape' => 'dot', 'main' => 'tapak', 'focus' => '50% 50%', 'shot' => 'bayi', 'side' => 'ungu'],
        'graduation' => ['accent' => '#3F5A7D', 'soft' => '#C6D4E4', 'shape' => 'paper', 'main' => 'topi', 'focus' => '50% 60%', 'shot' => 'jubah', 'side' => 'graduan'],
        'corporate' => ['accent' => '#8A6426', 'soft' => '#EAD7AC', 'shape' => 'paper', 'main' => 'lampu', 'focus' => '50% 50%', 'shot' => 'jamuan', 'side' => 'meja'],
    ],

    // Contoh kad digital. Nama dan tempat ialah contoh; teksnya di lang/*.json (kad.<majlis>.*).
    'cards' => [
        'wedding' => ['design' => 'songket', 'image' => 'merenjis', 'focus' => '78% 50%', 'initials' => 'A & F', 'at' => '2027-01-16T11:00:00+08:00', 'times' => ['11.00', '12.30', '13.00', '15.30']],
        'engagement' => ['design' => 'pelamin', 'image' => 'cincin', 'focus' => '50% 50%', 'initials' => 'H & I', 'at' => '2027-02-06T10:00:00+08:00', 'times' => ['10.00', '10.30', '11.30', '12.30']],
        'aqiqah' => ['design' => 'melur', 'image' => 'tapak', 'focus' => '50% 50%', 'initials' => 'Z', 'at' => '2027-04-03T10:30:00+08:00', 'times' => ['10.30', '11.00', '11.30', '12.00']],
        'graduation' => ['design' => 'melur', 'image' => 'graduan', 'focus' => '50% 30%', 'initials' => 'ML', 'at' => '2027-05-08T15:00:00+08:00', 'times' => ['15.00', '15.30', '16.00', '17.00']],
        'corporate' => ['design' => 'malam', 'image' => 'dewan-malam', 'focus' => '50% 50%', 'initials' => 'MG', 'at' => '2027-12-10T19:00:00+08:00', 'times' => ['19.00', '20.00', '21.00', '22.30']],
    ],
    'card_designs' => ['songket', 'pelamin', 'melur', 'malam'],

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
