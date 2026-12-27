<section class="mood relative overflow-hidden pt-52 lg:pt-72">
    <div class="petals" aria-hidden="true">@for ($i = 0; $i < 12; $i++)<i style="--n:{{ $i }};left:{{ ($i * 41 + 7) % 100 }}%"></i>@endfor</div>
    <div class="wrap relative text-center">
        <h2 data-rise class="t-1 mx-auto max-w-[13em]">{{ __('cta.title') }}</h2>
        <p class="t-lead mx-auto mt-6 max-w-[30em]">{{ __('cta.body') }}</p>
        <div class="mt-9 flex flex-wrap justify-center gap-3">
            <a href="{{ lroute('tempah') }}" class="btn btn-primary">{{ __('nav.create') }}</a>
            <x-marketing.whatsapp class="btn btn-secondary" />
        </div>
    </div>
    <div class="arches" data-play aria-hidden="true">
        @foreach (array_filter(config('site.events'), fn ($event) => $event['tab'] ?? true) as $event)<div class="arch" style="--n:{{ $loop->index }}"><img src="{{ asset("images/{$event['main']}.webp") }}" alt="" loading="lazy" style="object-position:{{ $event['focus'] }}"></div>@endforeach
    </div>
</section>
