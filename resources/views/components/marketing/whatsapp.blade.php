@php($number = config('site.whatsapp'))
<a {{ $attributes }} href="{{ $number ? 'https://wa.me/'.$number.'?text='.rawurlencode(__('cta.message', ['name' => config('site.name')])) : lroute('hubungi') }}">{{ $slot->isEmpty() ? __($number ? 'cta.whatsapp' : 'cta.contact') : $slot }}</a>
