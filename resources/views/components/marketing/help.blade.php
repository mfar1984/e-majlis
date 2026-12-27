{{-- Satu butang bantuan. Anak panah dilukis dengan topeng: garisan penuh dalam topeng mendedahkan garisan putus-putus. --}}
<div class="help" x-data="help" x-bind:data-open="open ? 'true' : 'false'" data-open="false" x-on:keydown.escape="shut(true)" x-on:click.outside="shut()" x-on:focusout="if ($event.relatedTarget && ! $el.contains($event.relatedTarget)) shut()">
    <div id="bantuan" class="help-menu" x-bind:inert="! open" inert>
        <svg class="help-arrows" viewBox="0 0 352 272" fill="none" aria-hidden="true">
            @foreach ([['M330 204C366 150 352 58 280 50', 'translate(276 50) rotate(6)', 0], ['M284 254C224 284 148 262 138 194', 'translate(137 188) rotate(80)', 1]] as [$line, $place, $turn])
                <g style="--n:{{ $turn }}">
                    <mask id="lukis-{{ $turn }}" maskUnits="userSpaceOnUse" x="0" y="0" width="368" height="288"><path d="{{ $line }}" pathLength="1" stroke="#fff" stroke-width="8"/></mask>
                    <path d="{{ $line }}" mask="url(#lukis-{{ $turn }})" stroke="currentColor" stroke-width="2.6" stroke-dasharray="7 6"/>
                    <g transform="{{ $place }}"><path d="M0 0l19-9-5 9 5 9z" class="help-head" fill="currentColor" stroke="currentColor" stroke-linejoin="round"/></g>
                </g>
            @endforeach
        </svg>
        <x-marketing.whatsapp class="help-pick" style="--n:0">
            <i><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3.5 22.5l1.4-5A9.6 9.6 0 1 1 8.7 21.2z"/><path d="M9.3 8.2c-1 .9-.9 2.5.6 4.7 1.6 2.3 3.800 4 5.7 4.1 1.3 0 2.2-.8 2.3-1.9l-2.5-1.4-1.2 1.2c-1.3-.6-2.5-1.8-3.2-3.2l1.1-1.2-1.3-2.5c-.5-.1-1.1-.1-1.5.2z"/></svg></i>
            <span><b>{{ __('help.whatsapp') }}</b><small>{{ __('help.whatsapp.line') }}</small></span>
        </x-marketing.whatsapp>
        <a href="{{ lroute('tiket') }}" class="help-pick" style="--n:1">
            <i><svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7h20v4a2.2 2.2 0 0 0 0 4.4V19H3v-3.6A2.2 2.2 0 0 0 3 11zM16 7v2M16 12v2M16 17v2"/></svg></i>
            <span><b>{{ __('help.ticket') }}</b><small>{{ __('help.ticket.line') }}</small></span>
        </a>
    </div>
    <button type="button" class="help-button" x-ref="button" x-on:click="open = ! open" aria-controls="bantuan" aria-expanded="false" x-bind:aria-expanded="open ? 'true' : 'false'" aria-label="{{ __('help.open') }}" x-bind:aria-label="open ? '{{ __('help.close') }}' : '{{ __('help.open') }}'">
        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><g><path d="M4 24l1.7-5A10 10 0 1 1 9.6 22.7z"/><path d="M10 11.5h8M10 15.5h5"/></g><path d="M8 8l12 12M20 8L8 20"/></svg>
    </button>
</div>
