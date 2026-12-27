@inject('catalog', 'App\Support\CardCatalog')
@php
    $name = $catalog->name($card);
    $samples = collect($catalog->occasions())->map(fn ($event, $occasion) => $catalog->sample($event, $card, $occasion));
    $start = array_key_first($catalog->occasions($card));
    $samples = $samples->only($start)->union($samples);
    $plans = collect(config('site.camera_plans'))->mapWithKeys(fn ($plan) => [$plan => config("site.plans.$plan.price")]);
    $url = lroute('kad-digital.kad', ['card' => $card['slug']]);
@endphp
<x-layouts.marketing :title="__('order.title')" :index="false">
    <x-slot:head><style>{!! $catalog->css([$card]) !!}</style></x-slot:head>
    <section class="wrap pt-4 pb-24" x-data="offer({{ $card['price'] }}, @js($plans))">
        <nav class="crumbs" aria-label="{{ __('shop.crumbs') }}"><a href="{{ lroute('kad-digital') }}">{{ __('nav.card') }}</a><span aria-hidden="true">/</span><a href="{{ $url }}">{{ $name }}</a><span aria-hidden="true">/</span><span aria-current="page">{{ __('order.title') }}</span></nav>
        <h1 class="t-2 mt-2 mb-8">{{ __('order.title') }}</h1>
        <div class="order-grid" x-data="order(@js($samples), '{{ $start }}')">
            <div class="grid gap-6">
                <fieldset class="order-box">
                    <legend class="t-3 float-left mb-5 w-full">{{ __('order.package', ['camera' => __('camera.name')]) }}</legend>
                    <div class="clear-both grid gap-3">
                        <label class="option"><input type="radio" name="kamera" value="" x-model="plan" checked><span><b>{{ __('order.card.only') }}</b><span class="text-muted">{{ __('order.card.only.body') }}</span></span><span>RM{{ $card['price'] }}</span></label>
                        @foreach ($plans as $plan => $price)
                            <label class="option"><input type="radio" name="kamera" value="{{ $plan }}" x-model="plan"><span><b>{{ __('camera.name') }}, {{ __("pricing.$plan.name") }}</b><span class="text-muted">{{ __("pricing.$plan.1") }}. {{ __("pricing.$plan.4", plan_terms($plan)) }}.</span><br><span class="gift">{{ __('offer.free', ['price' => $card['price']]) }}</span></span><span>RM{{ $price }}</span></label>
                        @endforeach
                        <p class="mt-1 text-muted">{{ __('order.corporate', ['price' => config('site.plans.corporate.price')]) }} <a href="{{ lroute('korporat') }}" class="font-semibold text-terra-deep underline underline-offset-4">{{ __('pricing.corporate.cta') }}</a></p>
                    </div>
                </fieldset>
                <div class="order-box grid gap-5">
                    <h2 class="t-3">{{ __('order.event') }}</h2>
                    <label class="field">{{ __('menu.events') }}
                        <span class="shop-pick"><select x-model="at">@foreach (config('site.occasions') as $group => $of)<optgroup label="{{ __("occasions.$group") }}">@foreach (array_keys($of['items']) as $occasion)<option value="{{ $occasion }}" @selected($occasion === $start)>{{ __("occasions.$occasion") }}</option>@endforeach</optgroup>@endforeach</select><svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5"/></svg></span>
                    </label>
                    <label class="field">{{ __('order.names') }}
                        <input type="text" x-model="names" maxlength="40" autocomplete="off" placeholder="{{ $samples->first()['name'] }}" x-bind:placeholder="cards[at].name">
                    </label>
                    <label class="field">{{ __('order.date') }}
                        <input type="date" x-model="day">
                    </label>
                </div>
            </div>
            <aside class="order-view" aria-label="{{ __('order.summary') }}">
                <div class="kad-panel" data-design="{{ $card['slug'] }}">
                    <div class="kad-motif" aria-hidden="true"></div>
                    <x-marketing.kad-thumb :card="$card" :samples="$samples" live />
                </div>
                <div class="p-6">
                    <div class="mb-5 flex flex-wrap items-baseline justify-between gap-x-4"><h2 class="t-3">{{ $name }}</h2><a href="{{ lroute('kad-digital') }}" class="font-semibold text-terra-deep underline underline-offset-4">{{ __('order.change') }}</a></div>
                    <x-marketing.sum :price="$card['price']" />
                    <button type="button" class="btn btn-primary mt-5 w-full disabled:opacity-60" disabled aria-describedby="belum">{{ __('order.pay') }}</button>
                    <p id="belum" class="mt-3 t-small text-muted">{{ __('order.closed') }}</p>
                </div>
            </aside>
        </div>
    </section>
</x-layouts.marketing>
