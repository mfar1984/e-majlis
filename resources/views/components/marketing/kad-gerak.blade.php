@props(['motion'])
{{-- Muka depan yang bergerak. Setiap lapisan mekar apabila kad dibuka, kemudian bergoyang perlahan. --}}
<div class="gerak" data-hidup aria-hidden="true">
    <div class="gerak-pentas">
        <img src="{{ $motion['latar'] }}" alt="" class="gerak-latar">
        @foreach ($motion['kumpulan'] as $group)
            <div class="gerak-kumpulan" style="--px:{{ $group['paksi'][0] }}%;--py:{{ $group['paksi'][1] }}%;--buai:{{ $group['buai'] }}deg">
                @foreach ($group['lapisan'] as $layer)
                    @php($part = $motion['bahan'][$layer['bahan']])
                    <div class="gerak-lapisan" style="left:{{ $layer['x'] }}%;top:{{ $layer['y'] }}%;width:{{ $layer['lebar'] }}%;--px:{{ $part['paksi'][0] }}%;--py:{{ $part['paksi'][1] }}%;--putar:{{ $layer['putar'] }}deg;--mula:{{ $layer['mula'] }}s;--buai:{{ $layer['buai'] }}deg;--n:{{ $loop->index }}"><i>@foreach ($part['fail'] as $file)<img src="{{ $file }}" alt="" style="--r:{{ $loop->index }}">@endforeach</i></div>
                @endforeach
            </div>
        @endforeach
        @isset($motion['jatuh'])
            @for ($i = 0; $i < $motion['jatuh']['bilangan']; $i++)
                <span class="gerak-jatuh" style="left:{{ ($i * 37 + 8) % 100 }}%;--n:{{ $i }};--masa:{{ 9 + ($i * 5) % 7 }}s;--saiz:{{ 3 + ($i * 7 % 5) * .7 }}%"><img src="{{ $motion['jatuh']['fail'][$i % count($motion['jatuh']['fail'])] }}" alt=""></span>
            @endfor
        @endisset
    </div>
</div>
