@php($photos = [['meja', -38, -30, -14], ['hidang', 34, -44, 11], ['kek', 4, 30, -7], ['orkid', -52, 34, 9], ['inai', 6, -8, 16], ['gerbang', 48, 20, -12], ['melati', -20, 52, -18], ['kesumba', 28, 58, 8], ['ungu', -4, -52, 6]])
<section x-data="gather" class="overflow-x-clip">
<div class="wrap grid gap-x-[7vw] py-24 lg:grid-cols-2 lg:py-0">
    <div class="gather-stage" x-ref="stage" aria-hidden="true">
        <div class="gather">
            @foreach ($photos as [$image, $x, $y, $r])
                <div style="--x:{{ $x }};--y:{{ $y }};--r:{{ $r }}deg"><img src="{{ asset("images/kecil-$image.webp") }}" alt="" loading="lazy"></div>
            @endforeach
        </div>
    </div>
    <div class="lg:order-first">
        <div class="flex flex-col justify-center pt-12 lg:min-h-[92svh] lg:pt-0">
            <h2 class="display text-[clamp(2.6rem,4.8vw,4.75rem)]">{{ __('problem.title') }}</h2>
            <h3 class="mt-10 text-xl font-semibold">{{ __('problem.old') }}</h3>
            <ul class="mt-4 grid gap-4 text-lg text-muted">
                @foreach ([1, 2, 3] as $n)
                    <li class="flex gap-3"><svg class="mt-1 shrink-0 text-[#B3261E]" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M5 5l10 10M15 5L5 15"/></svg>{{ __("problem.old$n") }}</li>
                @endforeach
            </ul>
        </div>
        <div x-ref="after" class="flex flex-col justify-center pt-24 lg:min-h-[92svh] lg:pt-0">
            <h3 class="display text-[clamp(2.6rem,4.8vw,4.75rem)]">{{ __('problem.new', ['name' => config('site.name')]) }}</h3>
            <ul class="mt-8 grid gap-5 text-xl">
                @foreach ([1, 2, 3] as $n)
                    <li class="flex gap-3"><x-marketing.tick class="mt-1.5" />{{ __("problem.new$n") }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
</section>
