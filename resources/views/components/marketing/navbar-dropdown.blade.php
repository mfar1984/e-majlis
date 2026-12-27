@props(['page' => 'home'])
@php($home = lroute('home'))
@php($stages = config('site.menu_features'))
@php($events = config('site.events'))
<header x-data="menubar" data-solid="false" x-bind:data-solid="solid || open ? 'true' : 'false'" x-on:keydown.escape="escape" x-on:click.outside="shut" x-on:focusout="if ($event.relatedTarget && ! $el.contains($event.relatedTarget)) shut()" class="nav">
    <div class="wrap nav-bar">
        <a href="{{ $home }}" class="flex justify-self-start"><x-marketing.logo /></a>
        <nav class="nav-links" aria-label="{{ __('nav.menu') }}">
            <a href="{{ $home }}#kad" x-bind:data-on="here === 'kad' ? 'true' : 'false'">{{ __('nav.card') }}</a>

            <div class="nav-drop" x-on:pointerenter="hover($event, 'features')" x-on:pointerleave="leave($event)">
                <button type="button" data-menu="features" x-on:click="toggle('features')" aria-expanded="false" x-bind:aria-expanded="panel === 'features' ? 'true' : 'false'" aria-controls="menu-ciri" x-bind:data-on="here === 'ciri' ? 'true' : 'false'">{{ __('menu.features') }}<x-marketing.arrow /></button>
                <div id="menu-ciri" class="nav-panel nav-mega" x-show="panel === 'features'" x-cloak x-transition.opacity.duration.200ms x-on:click="shut">
                    <div class="nav-stages">
                        @foreach ($stages as $stage => $group)
                            <div>
                                <img src="{{ asset("images/kecil-{$group['image']}.webp") }}" alt="" loading="lazy">
                                <h2>{{ __("menu.$stage") }}</h2>
                                @foreach ($group['items'] as $item => [$anchor, $icon])
                                    <a href="{{ $home }}#{{ $anchor }}"><i><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg></i>{{ __("menu.$item") }}</a>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                    <p>{{ __('menu.new', ['name' => config('site.name')]) }} <a href="{{ $home }}#cara">{{ __('menu.how') }}<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg></a></p>
                </div>
            </div>

            <div class="nav-drop relative" x-on:pointerenter="hover($event, 'events')" x-on:pointerleave="leave($event)">
                <button type="button" data-menu="events" x-on:click="toggle('events')" aria-expanded="false" x-bind:aria-expanded="panel === 'events' ? 'true' : 'false'" aria-controls="menu-majlis">{{ __('menu.events') }}<x-marketing.arrow /></button>
                <div id="menu-majlis" class="nav-panel nav-events" x-show="panel === 'events'" x-cloak x-transition.opacity.duration.200ms x-on:click="shut">
                    @foreach ($events as $event => $look)
                        <a href="{{ $home }}#kad" x-on:click="$dispatch('pilih-majlis', {{ $loop->index }})" style="--tint:{{ $look['soft'] }}"><img src="{{ asset("images/kecil-{$look['main']}.webp") }}" alt="" loading="lazy" style="object-position:{{ $look['focus'] }}"><span><b>{{ __("events.$event") }}</b><small>{{ __("events.$event.line") }}</small></span></a>
                    @endforeach
                </div>
            </div>

            <a href="{{ $home }}#harga" x-bind:data-on="here === 'harga' ? 'true' : 'false'">{{ __('nav.pricing') }}</a>
        </nav>
        <div class="col-start-3 flex items-center gap-1 justify-self-end lg:gap-2">
            <x-marketing.languages :page="$page" />
            <a href="{{ lroute('log-masuk') }}" class="link px-3 py-2 t-small font-semibold whitespace-nowrap max-lg:hidden">{{ __('nav.login') }}</a>
            <a href="{{ lroute('tempah') }}" class="btn btn-primary nav-create">{{ __('nav.create') }}</a>
            <button type="button" data-menu="phone" class="-mr-2 grid size-11 place-items-center lg:hidden" x-on:click="open = ! open" x-bind:aria-expanded="open ? 'true' : 'false'" aria-controls="menu" aria-label="{{ __('nav.menu') }}">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path x-show="! open" d="M3 8h18M3 16h18"/><path x-show="open" x-cloak d="M5 5l14 14M19 5L5 19"/></svg>
            </button>
        </div>
    </div>

    <div id="menu" x-show="open" x-cloak x-collapse class="nav-menu nav-phone lg:hidden">
        <nav class="wrap" aria-label="{{ __('nav.menu') }}" x-on:click="if ($event.target.closest('a')) shut()">
            <a href="{{ $home }}#kad">{{ __('nav.card') }}</a>
            <button type="button" x-on:click="toggle('features')" x-bind:aria-expanded="panel === 'features' ? 'true' : 'false'" aria-controls="telefon-ciri">{{ __('menu.features') }}<x-marketing.arrow /></button>
            <div id="telefon-ciri" x-show="panel === 'features'" x-cloak x-collapse>
                <div class="nav-stages">
                    @foreach ($stages as $stage => $group)
                        <div>
                            <h2>{{ __("menu.$stage") }}</h2>
                            @foreach ($group['items'] as $item => [$anchor, $icon])
                                <a href="{{ $home }}#{{ $anchor }}"><i><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg></i>{{ __("menu.$item") }}</a>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
            <button type="button" x-on:click="toggle('events')" x-bind:aria-expanded="panel === 'events' ? 'true' : 'false'" aria-controls="telefon-majlis">{{ __('menu.events') }}<x-marketing.arrow /></button>
            <div id="telefon-majlis" x-show="panel === 'events'" x-cloak x-collapse>
                <div class="nav-events">
                    @foreach ($events as $event => $look)
                        <a href="{{ $home }}#kad" x-on:click="$dispatch('pilih-majlis', {{ $loop->index }})" style="--tint:{{ $look['soft'] }}"><img src="{{ asset("images/kecil-{$look['main']}.webp") }}" alt="" loading="lazy" style="object-position:{{ $look['focus'] }}"><b>{{ __("events.$event") }}</b></a>
                    @endforeach
                </div>
            </div>
            <a href="{{ $home }}#harga">{{ __('nav.pricing') }}</a>
            <a href="{{ $home }}#cara">{{ __('nav.how') }}</a>
            <a href="{{ lroute('log-masuk') }}" class="nav-login">{{ __('nav.login') }}</a>
            <a href="{{ lroute('tempah') }}" class="btn btn-primary">{{ __('nav.create') }}</a>
        </nav>
    </div>
</header>
