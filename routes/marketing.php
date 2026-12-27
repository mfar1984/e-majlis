<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

/*
 | Laman hadapan. BM di "/", English di "/en", 中文 di "/zh".
 | Kumpulan "marketing" tidak memulakan sesi, jadi halaman ini boleh di-cache
 | dan tidak menyentuh pangkalan data.
 */
foreach (config('site.locales') as $locale => $options) {
    Route::middleware(['marketing', "locale:$locale"])
        ->prefix($options['prefix'])
        ->name("$locale.")
        ->group(function () {
            Route::get('/', [LandingController::class, 'home'])->name('home');
            Route::get('/demo', [LandingController::class, 'demo'])->name('demo');

            Route::get('/kad-digital', [CardController::class, 'index'])->name('kad-digital');
            Route::get('/kad-digital/{card}', [CardController::class, 'show'])->name('kad-digital.kad');
            Route::get('/kad-digital/{card}/tempah', [CardController::class, 'order'])->name('kad-digital.tempah');

            foreach (array_keys(config('site.upcoming')) as $page) {
                Route::get("/$page", [LandingController::class, 'upcoming'])->defaults('page', $page)->name($page);
            }
        });
}
