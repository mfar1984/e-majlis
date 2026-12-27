@props(['page' => 'home'])
@php($links = ['nav.how' => lroute('home').'#cara', 'nav.features' => lroute('home').'#ciri', 'nav.demo' => lroute('home').'#demo', 'nav.pricing' => lroute('home').'#harga', 'nav.corporate' => lroute('korporat')])
<header x-data="{ open: false }" x-on:keydown.escape="open = false" class="sticky top-0 z-40 border-b border-ink/10 bg-cream">
    <div class="wrap flex h-[72px] items-center gap-4 xl:gap-8">
        <a href="{{ lroute('home') }}" class="mr-auto"><x-marketing.logo /></a>
        <nav class="hidden items-center gap-6 lg:flex">
            @foreach ($links as $label => $url)
                <a href="{{ $url }}" class="link py-3 text-[15px] font-medium">{{ __($label) }}</a>
            @endforeach
        </nav>
        <x-marketing.languages :page="$page" class="hidden sm:flex" />
        <a href="{{ lroute('log-masuk') }}" class="link hidden py-3 text-[15px] font-medium lg:block">{{ __('nav.login') }}</a>
        <a href="{{ lroute('tempah') }}" class="btn btn-ink !min-h-11 !px-5 text-[15px]">{{ __('nav.create') }}</a>
        <button type="button" class="-mr-2 grid size-11 place-items-center lg:hidden" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-controls="menu" aria-label="{{ __('nav.menu') }}">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path x-show="! open" d="M3 8h18M3 16h18"/><path x-show="open" x-cloak d="M5 5l14 14M19 5L5 19"/></svg>
        </button>
    </div>
    <div id="menu" x-show="open" x-cloak x-collapse class="lg:hidden">
        <nav class="wrap grid pb-6" x-on:click="open = false">
            @foreach ($links + ['nav.login' => lroute('log-masuk')] as $label => $url)
                <a href="{{ $url }}" class="border-b border-ink/10 py-4 text-lg font-medium">{{ __($label) }}</a>
            @endforeach
            <x-marketing.languages :page="$page" class="-ml-2 pt-4 sm:hidden" />
        </nav>
    </div>
</header>
