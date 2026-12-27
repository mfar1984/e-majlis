<section id="harga" class="wrap py-24 lg:py-36">
    <h2 data-rise class="display max-w-[12em] text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('pricing.title') }}</h2>
    <div class="mt-14 grid gap-4 lg:mt-20 lg:grid-cols-[minmax(0,6fr)_minmax(0,5fr)_minmax(0,5fr)]">
        @foreach (config('site.plans') as $key => $plan)
            <article data-rise @class(['flex flex-col rounded-3xl p-7 sm:p-9', 'bg-ink text-white' => $plan['featured'], 'bg-sand' => ! $plan['featured']])>
                <div class="flex items-center justify-between gap-3">
                    <h3 class="text-2xl font-semibold tracking-tight">{{ __("pricing.$key.name") }}</h3>
                    @if ($plan['featured'])<span class="rounded-full bg-sage px-3.5 py-1 text-[15px] font-medium text-white">{{ __('pricing.recommended') }}</span>@endif
                </div>
                <p @class(['mt-1 text-[17px]', 'text-white/75' => $plan['featured'], 'text-muted' => ! $plan['featured']])>{{ __("pricing.$key.for") }}</p>
                <p class="mt-9 flex flex-wrap items-baseline gap-x-3">
                    @if ($key === 'corporate')<span class="text-[17px]">{{ __('pricing.from') }}</span>@endif
                    <span class="display text-[clamp(4.5rem,8vw,7.5rem)] !leading-[.85]">RM{{ $plan['price'] }}</span>
                    @if ($plan['was'])<s class="text-xl opacity-70">RM{{ $plan['was'] }}</s>@endif
                </p>
                <p @class(['mt-4 text-[15px]', 'text-white/75' => $plan['featured'], 'text-muted' => ! $plan['featured']])>{{ __('pricing.once') }}</p>
                <ul class="my-8 grid gap-3.5 text-[17px]">
                    @for ($n = 1; $n <= $plan['features']; $n++)
                        <li class="flex gap-3"><x-marketing.tick @class(['mt-1', '!text-[#B9D3AE]' => $plan['featured']]) />{{ __("pricing.$key.$n") }}</li>
                    @endfor
                </ul>
                <a href="{{ lroute($plan['route'], $plan['route'] === 'tempah' ? ['pakej' => $key] : []) }}" @class(['btn mt-auto', 'btn-terra' => $plan['featured'], 'btn-ink' => ! $plan['featured']])>{{ __("pricing.$key.cta") }}</a>
            </article>
        @endforeach
    </div>
    <div class="mt-10 grid items-start gap-x-16 gap-y-6 lg:grid-cols-2">
        <div>
            <h3 class="font-semibold">{{ __('pricing.pay') }}</h3>
            <ul class="mt-3 flex flex-wrap gap-2">
                @foreach (config('site.payments') as $method)<li class="rounded-lg border border-ink/20 px-3.5 py-2 text-[15px] font-medium">{{ $method }}</li>@endforeach
            </ul>
        </div>
        <p class="max-w-lg text-[17px] text-muted lg:justify-self-end">{{ __('pricing.note') }}</p>
    </div>
</section>
