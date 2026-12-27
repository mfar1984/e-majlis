@props(['qr'])
<section id="demo" x-data="camera" class="bg-ink text-white">
    <div class="hall" x-ref="hall">
        <div class="hall-photo" style="background-image:url({{ asset('images/dewan-malam.webp') }})" data-src="{{ asset('images/dewan-malam.webp') }}" x-ref="photo"></div>
        <div class="wrap relative z-10 pt-24 lg:pt-32">
            <div class="max-w-xl">
                <h2 class="display text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('demo.title') }}</h2>
                <p class="mt-5 max-w-md text-lg">{{ __('demo.body') }}</p>
                <div class="mt-7 flex flex-wrap gap-2">
                    @foreach (['warm', 'classic', 'mono'] as $tone)
                        <button type="button" class="pill pill-dark" x-on:click="tone = '{{ $tone }}'" x-bind:aria-pressed="tone === '{{ $tone }}'" aria-pressed="{{ $tone === 'warm' ? 'true' : 'false' }}">{{ __("tone.$tone") }}</button>
                    @endforeach
                </div>
                <div class="mt-12 hidden max-w-sm items-center gap-5 rounded-2xl bg-white p-4 text-ink lg:flex">
                    <x-marketing.qr :qr="$qr" class="!w-28 shrink-0" />
                    <p><b class="font-semibold">{{ __('demo.qr.title') }}</b><br><span class="text-[15px] text-muted">{{ __('demo.qr.body') }}</span></p>
                </div>
            </div>
        </div>
        <div class="phone" x-ref="phone" tabindex="0" role="group" aria-label="{{ __('demo.move') }}" x-on:pointerdown="grab" x-on:pointermove="drag" x-on:pointerup="drop" x-on:pointercancel="drop" x-on:keydown="nudge">
            <div class="flex justify-between px-5 pt-4 pb-3 text-sm font-medium"><span>Aiman & Farah</span><span class="font-mono" x-text="count">1/15</span></div>
            <div class="phone-view" x-ref="view" x-bind:data-tone="tone"><i x-ref="flash"></i></div>
            <div class="grid grid-cols-3 items-center justify-items-center px-3 py-6">
                <span class="phone-last" x-ref="last"></span>
                <button type="button" class="shutter" x-on:click="shoot" x-bind:disabled="left === 0" aria-label="{{ __('demo.shoot') }}"></button>
                <span class="font-mono text-xl" aria-live="polite" x-text="left">15</span>
            </div>
        </div>
    </div>
    <div class="roll" x-ref="roll" x-show="left < 15" x-cloak role="group" aria-label="{{ __('demo.roll') }}"></div>
    <div class="wrap flex items-center gap-4 pb-10" x-show="left === 0" x-cloak><p>{{ __('demo.empty') }}</p><button type="button" class="btn btn-light" x-on:click="reset">{{ __('demo.reset') }}</button></div>
</section>
