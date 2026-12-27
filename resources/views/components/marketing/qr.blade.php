@props(['qr'])
<svg {{ $attributes->merge(['class' => 'block w-full']) }} viewBox="0 0 {{ $qr['size'] }} {{ $qr['size'] }}" role="img" aria-label="QR"><use href="#qr"/></svg>
