<section id="soalan" class="wrap grid gap-x-[7vw] gap-y-10 pb-24 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:pb-36">
    <h2 data-rise class="display self-start text-[clamp(2.6rem,5.4vw,5.5rem)] lg:sticky lg:top-28">{{ __('faq.title') }}</h2>
    <div x-data="{ open: 1 }" class="border-t border-ink/20">
        @for ($n = 1; $n <= 8; $n++)
            <div class="border-b border-ink/20">
                <h3><button type="button" class="flex w-full items-center justify-between gap-6 py-5 text-left text-xl font-semibold" x-on:click="open = open === {{ $n }} ? 0 : {{ $n }}" x-bind:aria-expanded="open === {{ $n }}" aria-controls="jawapan-{{ $n }}">{{ __("faq.$n.q") }}
                    <svg class="shrink-0 text-terra transition-transform duration-300" x-bind:class="open === {{ $n }} && 'rotate-45'" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M11 3v16M3 11h16"/></svg></button></h3>
                <div id="jawapan-{{ $n }}" x-show="open === {{ $n }}" x-collapse><p class="max-w-[38em] pr-10 pb-6 text-lg text-muted">{{ __("faq.$n.a") }}</p></div>
            </div>
        @endfor
    </div>
</section>
