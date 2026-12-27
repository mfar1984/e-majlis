<section class="bg-ink py-3 text-white" aria-label="{{ __('events.label') }}">
    <ul class="events">
        @foreach (['tabur', 'cincin', 'melati', 'anyelir', 'dewan-malam'] as $i => $image)
            <li tabindex="0">
                <img src="{{ asset("images/$image.webp") }}" alt="" loading="lazy">
                <span class="display">{{ __('events.'.($i + 1)) }}</span>
            </li>
        @endforeach
    </ul>
</section>
