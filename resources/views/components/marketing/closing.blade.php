<section class="relative overflow-hidden bg-terra text-white">
    <div class="wrap grid items-center gap-12 py-24 lg:min-h-[640px] lg:grid-cols-2 lg:py-32">
        <div class="relative z-10">
            <h2 data-rise class="display text-[clamp(3rem,6.4vw,6.5rem)]">{{ __('cta.title') }}</h2>
            <p class="mt-6 max-w-md text-xl">{{ __('cta.body') }}</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ lroute('tempah') }}" class="btn btn-light">{{ __('nav.create') }}</a>
                <x-marketing.whatsapp class="btn btn-ink" />
            </div>
        </div>
        <div class="fall" data-play aria-hidden="true">
            @foreach (['kek', 'dewan-malam', 'inai', 'meja', 'orkid'] as $i => $image)
                <span style="--i:{{ $i }}"><img src="{{ asset("images/kecil-$image.webp") }}" alt="" loading="lazy"></span>
            @endforeach
        </div>
    </div>
</section>
