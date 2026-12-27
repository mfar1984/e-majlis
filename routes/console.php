<?php

use App\Support\Sales;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('orders:cancel-stale', function (Sales $sales) {
    $this->info($sales->cancelStale().' tempahan dibatalkan.');
})->purpose('Batalkan tempahan yang terlalu lama tidak dibayar');

Schedule::command('orders:cancel-stale')->hourly()->withoutOverlapping();
Schedule::command('model:prune')->daily();
