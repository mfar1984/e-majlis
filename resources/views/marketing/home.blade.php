<x-layouts.marketing>
    {{-- Satu laluan QR, digunakan semula oleh setiap <x-marketing.qr> --}}
    <svg width="0" height="0" class="absolute" aria-hidden="true"><path id="qr" fill="currentColor" shape-rendering="crispEdges" d="{{ $qr['path'] }}"/></svg>
    <x-marketing.hero :qr="$qr" />
    <x-marketing.drape />
    <x-marketing.problem />
    <x-marketing.kad :qr="$qr" />
    <x-marketing.steps :qr="$qr" />
    <x-marketing.features :qr="$qr" />
    <x-marketing.demo :qr="$qr" />
    <x-marketing.voices />
    <x-marketing.pricing />
    <x-marketing.testimonials />
    <x-marketing.faq />
    <x-marketing.drape />
    <x-marketing.closing />
</x-layouts.marketing>
