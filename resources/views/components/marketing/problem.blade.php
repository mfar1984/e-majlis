{{-- [gambar, kedudukan berselerak (% lebar, % tinggi) di komputer, di telefon, putaran] --}}
@php($photos = [
    ['lampu', 7, 19, 10, 20, -10], ['akad', 94, 17, 40, 14, 8], ['topi', 79, 40, 70, 24, -6],
    ['tangan', 21, 43, 98, 16, 7], ['merenjis', 50, 103, 24, 72, 4], ['ramai', 93, 66, 54, 68, -8],
    ['tapak', 6, 69, 84, 76, -7], ['cincin', 22, 93, 0, 82, 9], ['angpau', 79, 92, 112, 80, 6],
])
<section x-data="gather" class="scene">
    <div class="gather-stage" x-ref="stage" aria-hidden="true">
        <x-marketing.backdrop motif="bunga" :petals="12" />
        <div class="album">
            <p><b>Aiman & Farah</b><span>{{ __('events.wedding.date') }}</span></p>
            <div class="gather" x-ref="grid">
                @foreach ($photos as [$image, $x, $y, $mx, $my, $r])
                    <div data-at="{{ $x }},{{ $y }},{{ $mx }},{{ $my }}" style="--r:{{ $r }}deg;--n:{{ $loop->index }}"><img src="{{ asset("images/kecil-$image.webp") }}" alt="" loading="lazy"></div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="scene-old wrap">
        <h2 class="t-1">{{ __('problem.title') }}</h2>
        <h3 class="t-3 mt-7 text-terra-deep">{{ __('problem.old') }}</h3>
        <ul class="mt-4 grid gap-3">
            @foreach ([1, 2, 3] as $n)
                <li><svg class="shrink-0 text-[#A8322A]" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>{{ __("problem.old$n") }}</li>
            @endforeach
        </ul>
    </div>
    <div x-ref="after" class="scene-new wrap">
        <div>
            <h3 class="t-1">{{ __('problem.new', ['name' => config('site.name')]) }}</h3>
            <ul class="t-lead mt-8 grid gap-5">
                @foreach ([1, 2, 3] as $n)
                    <li class="flex gap-3"><x-marketing.tick class="mt-1.5" />{{ __("problem.new$n") }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
