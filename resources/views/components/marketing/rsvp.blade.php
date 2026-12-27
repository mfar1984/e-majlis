@php($links = [
    'map' => 'M10 18s6-5.2 6-10A6 6 0 0 0 4 8c0 4.8 6 10 6 10zM10 10.2a2.2 2.2 0 1 0 0-4.4 2.2 2.2 0 0 0 0 4.4z',
    'kaut' => 'M3 6h14v10H3zM3 6l7 5.5L17 6M7 3h6',
    'camera' => 'M3 6.5h3L7.5 4h5L14 6.5h3V16H3zM10 14a3 3 0 1 0 0-6 3 3 0 0 0 0 6z',
])
<article data-rise class="tile lift bg-white md:col-span-6 lg:col-span-7" x-data="rsvp">
    <x-marketing.tile-text name="rsvp" class="text-muted" />
    <div class="mt-auto grid flex-1 items-center gap-7 p-7 sm:grid-cols-2">
        <div class="invite" aria-hidden="true">
            <img src="{{ asset('images/kecil-merenjis.webp') }}" alt="" loading="lazy">
            <b>Aiman & Farah</b>
            <span class="t-small text-muted">{{ __('events.wedding.date') }}</span>
            <ul>
                @foreach ($links as $link => $path)
                    <li><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="{{ $path }}"/></svg>{{ __("features.rsvp.$link") }}</li>
                @endforeach
            </ul>
        </div>
        <div class="grid gap-4">
            <p class="font-semibold">{{ __('features.rsvp.ask') }}</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="pill pill-line" aria-pressed="true" x-bind:aria-pressed="coming ? 'true' : 'false'" x-on:click="answer(true)">{{ __('features.rsvp.yes') }}</button>
                <button type="button" class="pill pill-line" aria-pressed="false" x-bind:aria-pressed="coming ? 'false' : 'true'" x-on:click="answer(false)">{{ __('features.rsvp.no') }}</button>
            </div>
            <div class="flex items-center justify-between gap-3 transition-opacity" x-bind:class="coming || 'opacity-30'">
                <span>{{ __('features.rsvp.guests') }}</span>
                <span class="flex items-center gap-3">
                    <button type="button" class="step-button" x-on:click="change(-1)" x-bind:disabled="! coming" aria-label="{{ __('features.rsvp.less') }}">&minus;</button>
                    <b class="w-6 text-center font-serif text-2xl font-medium" aria-live="polite" x-text="guests">2</b>
                    <button type="button" class="step-button" x-on:click="change(1)" x-bind:disabled="! coming" aria-label="{{ __('features.rsvp.more') }}">+</button>
                </span>
            </div>
            <button type="button" class="btn btn-primary btn-md" x-on:click="sent = true"><span role="status" x-text="sent ? '{{ __('features.rsvp.sent') }}' : '{{ __('features.rsvp.send') }}'">{{ __('features.rsvp.send') }}</span></button>
        </div>
    </div>
</article>
