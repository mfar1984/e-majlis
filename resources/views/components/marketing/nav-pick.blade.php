@props(['card'])
@inject('catalog', 'App\Support\CardCatalog')
<a href="{{ lroute('kad-digital.kad', ['card' => $card['slug']]) }}">
    <span class="nav-frame" data-design="{{ $card['slug'] }}" aria-hidden="true"><x-marketing.kad-thumb :card="$card" :samples="collect([$catalog->sample($card['events'][0], $card)])" /></span>
    <b>{{ $catalog->name($card) }}</b><span>RM{{ $card['price'] }}</span>
</a>
