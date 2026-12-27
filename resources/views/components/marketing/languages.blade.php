@props(['page' => 'home'])
<div {{ $attributes->merge(['class' => 'flex items-center']) }} role="group" aria-label="{{ __('nav.language') }}">
    @foreach (config('site.locales') as $code => $locale)
        <a href="{{ lroute($page, [], $code) }}" hreflang="{{ $locale['html'] }}" lang="{{ $locale['html'] }}" aria-label="{{ $locale['name'] }}" data-locale="{{ $code }}"
            @if ($code === app()->getLocale()) aria-current="true" @endif
            class="grid min-h-11 min-w-11 place-items-center rounded-full px-2 text-[15px] font-medium text-muted hover:text-ink aria-[current]:font-bold aria-[current]:text-ink aria-[current]:underline aria-[current]:decoration-terra aria-[current]:decoration-2 aria-[current]:underline-offset-8">{{ $locale['label'] }}</a>
    @endforeach
</div>
