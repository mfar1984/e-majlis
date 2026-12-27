@props(['page' => 'home'])
@php($current = config('site.locales.'.app()->getLocale()))
<details {{ $attributes->merge(['class' => 'lang']) }} x-data x-on:click.outside="$el.open = false" x-on:focusout="if ($event.relatedTarget && ! $el.contains($event.relatedTarget)) $el.open = false" x-on:keydown.escape="if ($el.open) { $el.open = false; $el.firstElementChild.focus() }">
    <summary aria-label="{{ __('nav.language') }}: {{ $current['name'] }}">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="10" cy="10" r="7.5"/><path d="M2.5 10h15M10 2.5c5 4.6 5 10.4 0 15M10 2.5c-5 4.6-5 10.4 0 15"/></svg>
        {{ $current['label'] }}
        <svg class="lang-arrow" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 4.5L6 8l3.5-3.5"/></svg>
    </summary>
    <div>
        @foreach (config('site.locales') as $code => $locale)
            <a href="{{ lroute($page, [], $code) }}" hreflang="{{ $locale['html'] }}" lang="{{ $locale['html'] }}" data-locale="{{ $code }}" @if ($code === app()->getLocale()) aria-current="true" @endif>{{ $locale['name'] }}@if ($code === app()->getLocale())<x-marketing.tick />@endif</a>
        @endforeach
    </div>
</details>
