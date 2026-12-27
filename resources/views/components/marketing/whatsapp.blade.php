@php($number = config('site.whatsapp'))
<a {{ $attributes }} href="{{ $number ? 'https://wa.me/'.$number.'?text='.rawurlencode(__('cta.message', ['name' => config('site.name')])) : lroute('hubungi') }}">{{ $number ? __('cta.whatsapp') : __('cta.contact') }}</a>
