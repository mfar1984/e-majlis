@props(['motion'])
{{-- Muka depan yang bergerak. Setiap lapisan masuk apabila kad dibuka, kemudian terus bergerak perlahan. --}}
<div {{ $attributes->merge(['class' => 'gerak']) }} data-hidup aria-hidden="true">
    <div class="gerak-pentas">
        @if ($motion['latar'])<img src="{{ $motion['latar'] }}" alt="" class="gerak-latar">@endif
        @foreach ($motion['kumpulan'] as $group)
            <div class="gerak-kumpulan" style="--px:{{ $group['paksi'][0] }}%;--py:{{ $group['paksi'][1] }}%;--buai:{{ $group['buai'] }}deg">
                @foreach ($group['lapisan'] as $layer)
                    @php($part = $motion['bahan'][$layer['bahan']])
                    @php($time = $layer['masa'] ?? null)
                    <div class="gerak-lapisan" data-masuk="{{ $layer['masuk'] ?? 'mekar' }}" data-gerak="{{ $layer['gerak'] ?? 'buai' }}" style="left:{{ $layer['x'] }}%;top:{{ $layer['y'] }}%;width:{{ $layer['lebar'] }}%;--px:{{ $part['paksi'][0] }}%;--py:{{ $part['paksi'][1] }}%;--putar:{{ $layer['putar'] }}deg;--mula:{{ $layer['mula'] }}s;--buai:{{ $layer['buai'] }}deg;--jauh:{{ $layer['buai'] / 4 }}cqw;--n:{{ $loop->index }}@if ($time);--masa:{{ abs($time) }}s;--arah:{{ $time < 0 ? 'reverse' : 'normal' }}@endif"><i>@foreach ($part['fail'] as $file)<img src="{{ $file }}" alt="" style="--r:{{ $loop->index }}">@endforeach</i></div>
                @endforeach
            </div>
        @endforeach
        @isset($motion['jatuh'])
            @for ($i = 0; $i < $motion['jatuh']['bilangan']; $i++)
                <span class="gerak-jatuh" data-arah="{{ $motion['jatuh']['arah'] ?? 'turun' }}" style="left:{{ ($i * 37 + 8) % 100 }}%;--n:{{ $i }};--masa:{{ 9 + ($i * 5) % 7 }}s;--saiz:{{ 3 + ($i * 7 % 5) * .7 }}%"><img src="{{ $motion['jatuh']['fail'][$i % count($motion['jatuh']['fail'])] }}" alt=""></span>
            @endfor
        @endisset
    </div>
</div>
