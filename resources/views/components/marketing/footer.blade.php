@php($site = config('site'))
@php($detail = fn (string $key) => $site[$key] ?: __("footer.todo.$key"))
@php($wide = config('site.menu') === 'dropdown')
<footer class="bg-cocoa pt-20 pb-28 text-white lg:pb-12">
    <div class="wrap">
        <div @class(['grid gap-x-10 gap-y-12 sm:grid-cols-2', $wide ? 'lg:grid-cols-[1.8fr_1fr_1fr_1fr_1.3fr]' : 'lg:grid-cols-[2fr_1fr_1.3fr_1.4fr]'])>
            <div class="sm:col-span-2 lg:col-span-1">
                <x-marketing.logo class="!text-2xl" />
                <p class="mt-4 max-w-xs text-white/75">{{ __('footer.tagline') }}</p>
                <address class="mt-7 grid gap-1 t-small text-white/75 not-italic"><span>{{ $detail('company') }}</span><span>{{ $detail('ssm') }}</span><span class="whitespace-pre-line">{{ $detail('address') }}</span>@if ($wide)<span class="mt-3">{{ $detail('email') }}</span><span>{{ $detail('whatsapp') }}</span>@endif</address>
            </div>
            @if ($wide)
                @foreach ([
                    'product' => ['nav.card' => '#kad', 'menu.features' => '#ciri', 'nav.pricing' => '#harga', 'nav.demo' => '#demo'],
                    'help' => ['nav.how' => '#cara', 'faq.title' => '#soalan', 'footer.lookup' => 'semak-tempahan'],
                    'company' => ['nav.corporate' => 'korporat', 'footer.partner' => 'rakan-niaga', 'footer.contact' => 'hubungi'],
                    'legal' => ['footer.terms' => 'terma-syarat', 'footer.privacy' => 'polisi-privasi', 'footer.refund' => 'polisi-bayaran-balik'],
                ] as $group => $links)
                    <nav class="foot" aria-label="{{ __("footer.$group") }}">
                        <h2>{{ __("footer.$group") }}</h2>
                        @foreach ($links as $label => $to)<a href="{{ $to[0] === '#' ? lroute('home').$to : lroute($to) }}">{{ __($label) }}</a>@endforeach
                    </nav>
                @endforeach
            @else
            <nav class="foot" aria-label="{{ __('footer.links') }}">
                <h2>{{ __('footer.links') }}</h2>
                @foreach (['nav.card' => 'kad', 'nav.how' => 'cara', 'nav.features' => 'ciri', 'nav.demo' => 'demo', 'nav.pricing' => 'harga'] as $label => $anchor)<a href="{{ lroute('home') }}#{{ $anchor }}">{{ __($label) }}</a>@endforeach
                <a href="{{ lroute('korporat') }}">{{ __('nav.corporate') }}</a><a href="{{ lroute('rakan-niaga') }}">{{ __('footer.partner') }}</a><a href="{{ lroute('semak-tempahan') }}">{{ __('footer.lookup') }}</a>
            </nav>
            <nav class="foot" aria-label="{{ __('footer.legal') }}">
                <h2>{{ __('footer.legal') }}</h2>
                <a href="{{ lroute('terma-syarat') }}">{{ __('footer.terms') }}</a><a href="{{ lroute('polisi-privasi') }}">{{ __('footer.privacy') }}</a><a href="{{ lroute('polisi-bayaran-balik') }}">{{ __('footer.refund') }}</a>
            </nav>
            <div class="foot">
                <h2>{{ __('footer.support') }}</h2>
                <a href="{{ lroute('hubungi') }}">{{ __('footer.contact') }}</a>
                <span>{{ $detail('email') }}</span><span>{{ $detail('whatsapp') }}</span><span>{{ $detail('hours') }}</span>
                @foreach (['tiktok' => 'TikTok', 'instagram' => 'Instagram'] as $key => $label)@if ($site[$key])<a href="{{ $site[$key] }}">{{ $label }}</a>@endif @endforeach
            </div>
            @endif
        </div>
        <div class="mt-16 flex flex-wrap items-center justify-between gap-x-10 gap-y-4 border-t border-white/20 pt-7 t-small text-white/75">
            <p>© {{ date('Y') }} {{ $site['name'] }}. {{ __('footer.chip') }}</p>
            <x-marketing.languages class="lang-up" />
        </div>
        <details class="mt-4 t-small text-white/75"><summary class="min-h-11 cursor-pointer py-3">{{ __('footer.credits') }}</summary><p class="pb-4">{{ __('footer.credits.body') }} @foreach ($site['credits'] as $credit)<a href="{{ $credit['url'] }}" class="underline">{{ $credit['name'] }}</a>@if (! $loop->last), @endif @endforeach. <a href="https://creativecommons.org/licenses/by/2.0/" class="underline">CC BY 2.0</a></p></details>
    </div>
</footer>
<div x-data="buybar" x-bind:data-on="on" class="buybar lg:hidden" x-bind:inert="! on">
    <p class="mr-auto leading-tight"><b class="text-lg font-semibold">RM{{ config('site.plans.basic.price') }}</b><br><span class="t-small text-muted">{{ __('bar.once') }}</span></p>
    <a href="{{ lroute('tempah') }}" class="btn btn-primary btn-md">{{ __('nav.create') }}</a>
</div>
<x-marketing.whatsapp icon class="icon-btn ask" />
