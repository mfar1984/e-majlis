@props(['icon' => false])
@php($number = config('site.whatsapp'))
@php($label = $number ? __('cta.whatsapp') : __('cta.contact'))
<a {{ $attributes->merge($icon ? ['aria-label' => $label, 'title' => $label] : []) }} href="{{ $number ? 'https://wa.me/'.$number.'?text='.rawurlencode(__('cta.message', ['name' => config('site.name')])) : lroute('hubungi') }}">@if ($icon)<svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 19l1.4-4A8 8 0 1 1 7.5 18z"/><path d="M8 9.5h6M8 12.5h4"/></svg>@else{{ $label }}@endif</a>
