<?php

namespace App\Http\Controllers;

use App\Support\CardCatalog;
use App\Support\QrSvg;
use Illuminate\View\View;

class CardController extends Controller
{
    public function __construct(private readonly CardCatalog $catalog) {}

    public function index(): View
    {
        return view('marketing.cards', ['cards' => $this->catalog->mixed()]);
    }

    public function show(string $card): View
    {
        return view('marketing.card', [
            'card' => $this->card($card),
            'qr' => QrSvg::make(lroute('demo')),
        ]);
    }

    /**
     * Ringkasan sahaja. Akaun dan bayaran CHIP belum dibina, jadi tiada data dihantar.
     */
    public function order(string $card): View
    {
        return view('marketing.card-order', ['card' => $this->card($card)]);
    }

    private function card(string $slug): array
    {
        return $this->catalog->find($slug) ?? abort(404);
    }
}
