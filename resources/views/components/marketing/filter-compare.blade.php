<section x-data="{ tone: 'warm', scene: 'orkid', at: 50 }" class="wrap py-24 lg:py-36">
    <div class="grid items-end gap-6 lg:grid-cols-2">
        <h2 data-rise class="display text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('compare.title') }}</h2>
        <p data-rise class="max-w-md text-xl text-muted lg:justify-self-end">{{ __('compare.body') }}</p>
    </div>
    <div class="compare mt-12" x-bind:style="`--at:${at}%`">
        @foreach (['orkid', 'gelas', 'hidang'] as $scene)
            <div x-show="scene === '{{ $scene }}'" @if (! $loop->first) x-cloak @endif>
                <img src="{{ asset("images/$scene-asal.webp") }}" alt="{{ __('compare.original') }}" loading="lazy">
                <img src="{{ asset("images/$scene.webp") }}" alt="{{ __('compare.film') }}" loading="lazy" class="film" x-bind:data-tone="tone">
            </div>
        @endforeach
        <span class="chip left-5">{{ __('compare.film') }}</span><span class="chip right-5">{{ __('compare.original') }}</span>
        <span class="compare-grip" aria-hidden="true"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 6l-5 6 5 6M16 6l5 6-5 6"/></svg></span>
        <input type="range" min="3" max="97" value="50" x-model="at" aria-label="{{ __('compare.slider') }}">
    </div>
    <div class="mt-5 flex flex-wrap justify-between gap-x-10 gap-y-4">
        <div class="flex flex-wrap gap-2">
            @foreach (['warm', 'classic', 'mono'] as $tone)
                <button type="button" class="pill" x-on:click="tone = '{{ $tone }}'" x-bind:aria-pressed="tone === '{{ $tone }}'" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ __("tone.$tone") }}</button>
            @endforeach
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach (['gelas' => 1, 'orkid' => 2, 'hidang' => 3] as $scene => $n)
                <button type="button" class="pill flex items-center gap-2.5 !pl-1.5" x-on:click="scene = '{{ $scene }}'" x-bind:aria-pressed="scene === '{{ $scene }}'" aria-pressed="{{ $scene === 'orkid' ? 'true' : 'false' }}"><img src="{{ asset("images/kecil-$scene.webp") }}" alt="" loading="lazy" class="size-9 rounded-full object-cover">{{ __("scene.$n") }}</button>
            @endforeach
        </div>
    </div>
</section>
