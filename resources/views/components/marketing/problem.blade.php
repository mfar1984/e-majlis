@php($photos = [['lampu', -38, -30, -14], ['akad', 34, -44, 11], ['topi', 4, 30, -7], ['tangan', -52, 34, 9], ['merenjis', 6, -8, 16], ['ramai', 48, 20, -12], ['tapak', -20, 52, -18], ['cincin', 28, 58, 8], ['angpau', -4, -52, 6]])
<section x-data="gather" class="overflow-x-clip">
<div class="wrap grid gap-x-[7vw] pt-22 pb-24 lg:grid-cols-2 lg:pt-32 lg:pb-0">
    <div class="gather-stage" x-ref="stage" aria-hidden="true">
        <div class="gather">
            @foreach ($photos as [$image, $x, $y, $r])
                <div style="--x:{{ $x }};--y:{{ $y }};--r:{{ $r }}deg"><img src="{{ asset("images/kecil-$image.webp") }}" alt="" loading="lazy"></div>
            @endforeach
        </div>
    </div>
    <div class="lg:order-first">
        <div class="flex flex-col justify-center pt-12 lg:min-h-[92svh] lg:pt-0">
            <h2 class="t-2">{{ __('problem.title') }}</h2>
            <h3 class="t-3 mt-9">{{ __('problem.old') }}</h3>
            <ul class="mt-4 grid gap-4 t-body text-muted">
                @foreach ([1, 2, 3] as $n)
                    <li class="flex gap-3"><svg class="mt-1 shrink-0 text-[#A8322A]" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>{{ __("problem.old$n") }}</li>
                @endforeach
            </ul>
        </div>
        <div x-ref="after" class="flex flex-col justify-center pt-24 lg:min-h-[92svh] lg:pt-0">
            <h3 class="t-2">{{ __('problem.new', ['name' => config('site.name')]) }}</h3>
            <ul class="t-lead mt-8 grid gap-5">
                @foreach ([1, 2, 3] as $n)
                    <li class="flex gap-3"><x-marketing.tick class="mt-1.5" />{{ __("problem.new$n") }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
</section>
