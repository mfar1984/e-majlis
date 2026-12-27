@props(['samples', 'card' => null, 'live' => false])
{{-- Muka depan kad. Kad dengan depan.webp memakai lukisan itu; yang lain memakai gambar tuan rumah dalam bingkai. --}}
@php($first = $samples->first())
@php($art = $card['art'] ?? null)
<header @class(['kad-cover', 'kad-lukisan' => $art]) data-huruf="{{ $card['font'] ?? 'klasik' }}">
    @if ($art)
        <img src="{{ $live ? $art : ($card['thumb'] ?? $art) }}" alt="" width="400" height="740" @unless ($live) loading="lazy" @endunless>
        <div class="kad-words">
            <small @if ($live) x-text="card.kind" @endif>{{ $first['kind'] }}</small>
            <h3 @if ($live) x-text="card.stacked" @endif>{{ $first['stacked'] }}</h3>
            <p @if ($live) x-text="card.date" @endif>{{ $first['date'] }}</p>
        </div>
    @else
        <small @if ($live) x-text="card.kind" @endif>{{ $first['kind'] }}</small>
        <div class="kad-photo">
            @foreach ($live ? $samples : $samples->take(1) as $sample)<img src="{{ asset("images/kecil-{$sample['image']}.webp") }}" alt="" loading="lazy" style="object-position:{{ $sample['focus'] }}" @if ($live) x-show="at === {{ $loop->index }}" @endif @if (! $loop->first) x-cloak @endif>@endforeach
        </div>
        <h3 @if ($live) x-text="card.name" @endif>{{ $first['name'] }}</h3>
        <p @if ($live) x-text="card.date" @endif>{{ $first['date'] }}</p>
    @endif
    @if ($live)<svg class="kad-cue" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M4 7l6 6 6-6"/></svg>@endif
</header>
