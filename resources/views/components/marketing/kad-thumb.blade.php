@props(['card', 'samples', 'live' => false])
{{-- Kad kecil dalam bingkai telefon, untuk katalog dan ringkasan. --}}
<div {{ $attributes->merge(['class' => 'kad-thumb', 'data-design' => $card['slug'], 'data-bukaan' => $card['opening']]) }}>
    <div class="handset"><div class="kad-screen"><x-marketing.kad-cover :samples="$samples" :card="$card" :live="$live" /></div></div>
</div>
