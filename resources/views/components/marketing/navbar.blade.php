@props(['page' => 'home'])
{{-- Empat pautan utama sahaja, ikut susunan laman. Demo dan Korporat berada di kaki laman. --}}
@php($links = ['kad' => 'nav.card', 'cara' => 'nav.how', 'ciri' => 'nav.features', 'harga' => 'nav.pricing'])
<header x-data="navbar" data-solid="false" x-bind:data-solid="solid || open ? 'true' : 'false'" x-on:keydown.escape="open = false" x-on:click.outside="open = false" class="nav">
    <div class="wrap nav-bar">
        <a href="{{ lroute('home') }}" class="flex justify-self-start"><x-marketing.logo /></a>
        <nav class="nav-links" aria-label="{{ __('nav.menu') }}">
            @foreach ($links as $anchor => $label)
                <a href="{{ lroute('home') }}#{{ $anchor }}" x-bind:data-on="here === '{{ $anchor }}' ? 'true' : 'false'">{{ __($label) }}</a>
            @endforeach
        </nav>
        <div class="col-start-3 flex items-center gap-1 justify-self-end lg:gap-2">
            <x-marketing.languages :page="$page" />
            <a href="{{ lroute('log-masuk') }}" class="link px-3 py-2 t-small font-semibold whitespace-nowrap max-lg:hidden">{{ __('nav.login') }}</a>
            <a href="{{ lroute('tempah') }}" class="btn btn-primary nav-create">{{ __('nav.create') }}</a>
            <button type="button" class="-mr-2 grid size-11 place-items-center lg:hidden" x-on:click="open = ! open" x-bind:aria-expanded="open" aria-controls="menu" aria-label="{{ __('nav.menu') }}">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path x-show="! open" d="M3 8h18M3 16h18"/><path x-show="open" x-cloak d="M5 5l14 14M19 5L5 19"/></svg>
            </button>
        </div>
    </div>
    <div id="menu" x-show="open" x-cloak x-collapse class="nav-menu lg:hidden">
        <nav class="wrap grid pb-6" aria-label="{{ __('nav.menu') }}" x-on:click="open = false">
            @foreach ($links as $anchor => $label)
                <a href="{{ lroute('home') }}#{{ $anchor }}" class="border-b border-ink/10 py-4 text-lg font-semibold">{{ __($label) }}</a>
            @endforeach
            <a href="{{ lroute('log-masuk') }}" class="py-4 text-lg font-medium">{{ __('nav.login') }}</a>
            <a href="{{ lroute('tempah') }}" class="btn btn-primary mt-2">{{ __('nav.create') }}</a>
        </nav>
    </div>
</header>
