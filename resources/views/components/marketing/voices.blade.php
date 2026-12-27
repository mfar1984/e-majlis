<section class="bg-sage py-24 text-white lg:py-32">
    <div class="wrap">
        <h2 data-rise class="display max-w-[12em] text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('voice.title') }}</h2>
        <div class="mt-12 grid gap-x-16 gap-y-12 lg:mt-16 lg:grid-cols-2">
            @foreach ([1 => 8, 2 => 9] as $n => $seconds)
                <article x-data="voice({{ $seconds }})" class="border-t border-white/30 pt-6">
                    <div class="flex items-center gap-5">
                        <button type="button" x-on:click="toggle" class="grid size-16 shrink-0 place-items-center rounded-full bg-white text-ink transition-transform active:scale-95" x-bind:aria-label="playing ? '{{ __('voice.pause') }}' : '{{ __('voice.play') }}'" aria-label="{{ __('voice.play') }}">
                            <svg width="22" height="22" fill="currentColor" aria-hidden="true"><path x-show="! playing" d="M6 3l13 8-13 8z"/><path x-show="playing" x-cloak d="M4 3h5v16H4zM13 3h5v16h-5z"/></svg>
                        </button>
                        <div class="bars" x-bind:style="`--p:${progress * 100}%`" aria-hidden="true">@for ($i = 0; $i < 44; $i++)<i style="height:{{ round(14 + abs(sin($i * (1.1 + $n * .3)) * cos($i * .41)) * 86) }}%"></i>@endfor</div>
                        <span class="font-mono text-[15px]" x-text="clock">0:0{{ $seconds }}</span>
                    </div>
                    <p class="display mt-7 text-3xl !leading-snug sm:text-4xl">{{ __("voice.$n.text") }}</p>
                    <p class="mt-4 text-[17px]">{{ __("voice.$n.name") }}</p>
                </article>
            @endforeach
        </div>
        <p class="mt-10 text-[15px] text-white/85">{{ __('voice.note') }}</p>
    </div>
</section>
