@php($site = config('site'))
@php($detail = fn (string $key) => $site[$key] ?: __("footer.todo.$key"))
<footer class="bg-ink pt-20 pb-28 text-white lg:pb-12">
    <div class="wrap">
        <div class="grid gap-x-10 gap-y-12 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1.3fr_1.4fr]">
            <div class="sm:col-span-2 lg:col-span-1">
                <x-marketing.logo class="!text-2xl" />
                <p class="mt-4 max-w-xs text-white/75">{{ __('footer.tagline') }}</p>
                <address class="mt-7 grid gap-1 text-[15px] text-white/75 not-italic"><span>{{ $detail('company') }}</span><span>{{ $detail('ssm') }}</span><span class="whitespace-pre-line">{{ $detail('address') }}</span></address>
            </div>
            <nav class="foot" aria-label="{{ __('footer.links') }}">
                <h2>{{ __('footer.links') }}</h2>
                @foreach (['nav.how' => 'cara', 'nav.demo' => 'demo', 'nav.pricing' => 'harga'] as $label => $anchor)<a href="{{ lroute('home') }}#{{ $anchor }}">{{ __($label) }}</a>@endforeach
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
        </div>
        <div class="mt-16 flex flex-wrap items-center justify-between gap-x-10 gap-y-4 border-t border-white/20 pt-7 text-[15px] text-white/75">
            <p>© {{ date('Y') }} {{ $site['name'] }}. {{ __('footer.chip') }}</p>
            <x-marketing.languages class="-ml-2 [&_a]:!text-white [&_a]:!decoration-white" />
        </div>
        <details class="mt-4 text-sm text-white/75"><summary class="min-h-11 cursor-pointer py-3">{{ __('footer.credits') }}</summary><p class="pb-4">{{ __('footer.credits.body') }} @foreach ($site['credits'] as $credit)<a href="{{ $credit['url'] }}" class="underline">{{ $credit['name'] }}</a>@if (! $loop->last), @endif @endforeach. <a href="https://creativecommons.org/licenses/by/2.0/" class="underline">CC BY 2.0</a></p></details>
    </div>
</footer>
<div x-data="buybar" x-bind:data-on="on" class="buybar lg:hidden" x-bind:inert="! on">
    <p class="mr-auto leading-tight"><b class="text-lg font-semibold">RM{{ config('site.plans.basic.price') }}</b><br><span class="text-sm text-muted">{{ __('bar.once') }}</span></p>
    <a href="{{ lroute('tempah') }}" class="btn btn-terra !min-h-12">{{ __('nav.create') }}</a>
</div>
<x-marketing.whatsapp class="btn btn-ink fixed right-6 bottom-6 z-30 hidden !min-h-12 text-[15px] shadow-xl lg:inline-flex" />
