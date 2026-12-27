@props(['motif' => null, 'petals' => 0])
{{-- Latar berlapis: cahaya, bokeh, motif emas dan kelopak. Semua warna mengikut --soft dan --accent majlis yang dipilih. --}}
<div {{ $attributes->merge(['class' => 'backdrop']) }} data-hidup aria-hidden="true">
    <i class="glow glow-a"></i><i class="glow glow-b"></i>
    @for ($i = 0; $i < 9; $i++)<i class="bokeh" style="--n:{{ $i }};left:{{ ($i * 41 + 3) % 100 }}%;top:{{ ($i * 29 + 6) % 92 }}%"></i>@endfor
    @if ($motif === 'bunga')
        <svg class="motif-bunga" viewBox="-200 -200 400 400" fill="none" stroke="currentColor">
            @foreach ([[8, 62, 26, 58], [16, 112, 19, 50], [24, 160, 15, 36]] as [$count, $at, $rx, $ry])
                @for ($i = 0; $i < $count; $i++)<ellipse cy="-{{ $at }}" rx="{{ $rx }}" ry="{{ $ry }}" transform="rotate({{ $i * 360 / $count }})"/>@endfor
            @endforeach
            <circle r="14"/><circle r="198"/>
        </svg>
    @elseif ($motif === 'songket')
        <i class="motif-songket"></i><i class="motif-rebung"></i>
    @elseif ($motif === 'gerbang')
        <i class="motif-gerbang"></i><i class="motif-gerbang motif-kanan"></i>
    @elseif ($motif === 'gelombang')
        @for ($i = 0; $i < 6; $i++)<i class="motif-gelombang" style="--n:{{ $i }}"></i>@endfor
    @endif
    @if ($petals)<div class="petals">@for ($i = 0; $i < $petals; $i++)<i style="--n:{{ $i }};left:{{ ($i * 37 + 9) % 100 }}%"></i>@endfor</div>@endif
</div>
