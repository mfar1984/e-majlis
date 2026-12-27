@props(['qr'])
@php($price = config('site.plans.basic.price'))
<section data-hero class="relative overflow-hidden bg-sand">
    <div class="grid lg:min-h-[min(820px,calc(100svh-72px))] lg:grid-cols-[minmax(0,11fr)_minmax(0,12fr)]">
        <div class="flex flex-col justify-center px-[max(5vw,20px)] pt-8 pb-9 lg:py-16 lg:pr-[4vw] lg:pl-[max(5vw,calc((100vw-1320px)/2))]">
            <p class="mb-4 flex lg:mb-6 items-center gap-2.5 text-[15px] font-medium text-sage"><span class="size-2 rounded-full bg-sage" aria-hidden="true"></span>{{ __('hero.badge') }}</p>
            <h1 class="display text-[clamp(3.25rem,6.6vw,6.75rem)]">{{ __('hero.title') }}</h1>
            <p class="mt-4 text-lg font-semibold lg:mt-6 sm:text-2xl">{{ __('hero.lead') }}</p>
            <p class="mt-3 max-w-[34em] sm:text-lg text-muted">{{ __('hero.body') }}</p>
            <div class="mt-6 flex flex-wrap gap-2.5 max-sm:[&_.btn]:grow max-sm:[&_.btn]:px-4 lg:mt-8 lg:gap-3">
                <a href="{{ lroute('tempah', ['pakej' => 'basic']) }}" class="btn btn-terra">{{ __('hero.cta', ['price' => $price]) }}</a>
                <a href="#demo" class="btn btn-line">{{ __('hero.try') }}</a>
            </div>
            <ul class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-[15px] font-medium">
                @foreach (['hero.tick1', 'hero.tick2', 'hero.tick3'] as $tick)
                    <li class="flex items-center gap-2"><x-marketing.tick />{{ __($tick) }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Babak bergerak: imbas QR, tangkap, gambar keluar. Ganti dengan video sebenar apabila rakaman tersedia. --}}
        <div x-data="scene" x-bind:data-step="step" x-bind:data-shot="shot" data-step="5" data-shot="2" class="scene" role="img" aria-label="{{ __('hero.scene') }}">
            <img src="{{ asset('images/meja-lebar.webp') }}" alt="" width="1800" height="1200" fetchpriority="high" class="absolute inset-0 size-full object-cover">
            <div class="scene-card">
                <b class="display text-[1.7em] !leading-none">Aiman<br>& Farah</b>
                <x-marketing.qr :qr="$qr" class="my-[1em]" />
                <span class="text-[.72em] leading-snug">{{ __('card.scan') }}</span>
            </div>
            @foreach ([['meja', 1], ['inai', 2], ['tabur', 3]] as [$image, $n])
                <div class="scene-print" data-n="{{ $n }}"><img src="{{ asset("images/kecil-$image.webp") }}" alt="" width="347" height="520"></div>
            @endforeach
            <div class="scene-phone">
                <div class="scene-screen">
                    <div class="scene-scan" style="--meja:url({{ asset('images/kecil-meja-lebar.webp') }})"><div class="scene-target"><x-marketing.qr :qr="$qr" /></div><span class="scene-say">{{ __('phone.scan') }}</span><span class="scene-say scene-ok">{{ __('phone.found') }}</span></div>
                    <div class="scene-cam">
                        <img src="{{ asset('images/meja.webp') }}" alt="" data-n="1"><img src="{{ asset('images/inai.webp') }}" alt="" data-n="2"><img src="{{ asset('images/tabur.webp') }}" alt="" data-n="3">
                        <i></i>
                    </div>
                    <div class="scene-bar"><span class="shutter"></span><span class="font-mono text-[1.15em]" x-text="left">12</span></div>
                </div>
            </div>
            <button type="button" x-show="ready" x-cloak x-on:click="toggle" x-bind:aria-label="playing ? $el.dataset.pause : $el.dataset.play" data-pause="{{ __('hero.pause') }}" data-play="{{ __('hero.play') }}" class="absolute bottom-4 left-4 z-20 grid size-11 place-items-center rounded-full bg-ink text-white">
                <svg width="16" height="16" fill="currentColor" aria-hidden="true"><path x-show="playing" d="M3 2h3.5v12H3zM9.5 2H13v12H9.5z"/><path x-show="! playing" d="M4 2l10 6-10 6z"/></svg>
            </button>
        </div>
    </div>
</section>
