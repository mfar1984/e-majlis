@props(['card'])
@inject('catalog', 'App\Support\CardCatalog')
@php($url = lroute('kad-digital.kad', ['card' => $card['slug']]))
<article class="kad-tile" data-words="{{ $catalog->keywords($card) }}" data-theme="{{ $card['theme'] }}" data-faces="{{ json_encode($catalog->faces($card), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}" data-price="{{ $card['price'] }}">
    <div class="kad-panel" data-design="{{ $card['slug'] }}">
        <div class="kad-motif" aria-hidden="true"></div>
        <x-marketing.kad-thumb :card="$card" :samples="collect([$catalog->sample($card['events'][0], $card)])" aria-hidden="true" />
        <span class="kad-look" aria-hidden="true">{{ __('shop.look') }}</span>
    </div>
    <h3 class="t-3 mt-4"><a href="{{ $url }}">{{ $catalog->name($card) }}</a></h3>
    <p class="t-small text-muted">{{ $catalog->themes()[$card['theme']] }}, {{ $card['code'] }}</p>
    <div class="kad-foot">
        <p class="price"><span x-show="! camera">RM{{ $card['price'] }}</span><span x-show="camera" x-cloak><s>RM{{ $card['price'] }}</s> <em>{{ __('shop.free') }}</em></span></p>
        <a href="{{ lroute('kad-digital.tempah', ['card' => $card['slug']]) }}" class="btn btn-secondary" aria-label="{{ __('shop.order') }}: {{ $catalog->name($card) }}">{{ __('shop.order') }}</a>
    </div>
</article>
