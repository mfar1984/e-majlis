@props(['price'])
{{-- Jumlah, di dalam x-data="offer(...)". --}}
<dl {{ $attributes->merge(['class' => 'sum']) }} aria-live="polite">
    <div><dt>{{ __('nav.card') }}</dt><dd><span x-show="! plan">RM{{ $price }}</span><span x-show="plan" x-cloak><s>RM{{ $price }}</s><em>{{ __('shop.free') }}</em></span></dd></div>
    <div x-show="plan" x-cloak><dt>{{ __('camera.name') }}</dt><dd>RM<span x-text="plans[plan]"></span></dd></div>
    <div class="total"><dt>{{ __('order.total') }}</dt><dd>RM<span x-text="total">{{ $price }}</span></dd></div>
</dl>
