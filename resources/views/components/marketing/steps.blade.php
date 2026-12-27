@props(['qr'])
<section id="cara" class="bg-sand py-24 lg:py-36">
    <div class="wrap">
        <h2 data-rise class="display max-w-[14em] text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('steps.title') }}</h2>
        <ol class="mt-14 grid gap-x-6 gap-y-16 md:grid-cols-3 lg:mt-20">
            <li data-rise>
                <div class="step bg-terra">
                    <div class="printer" data-play>
                        <div class="printer-sheet">
                            @foreach ([1, 2] as $n)
                                <div class="bg-white p-[12%] text-center text-ink"><b class="display block text-xl !leading-none">Aiman & Farah</b><x-marketing.qr :qr="$qr" class="mt-3" /></div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <x-marketing.step-text n="1" />
            </li>
            <li data-rise>
                <div class="step">
                    <img src="{{ asset('images/gerbang.webp') }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                    <div class="absolute inset-x-[7%] bottom-[6%] grid gap-2" data-play>
                        @foreach ([['Mak Teh', 'phone'], ['Hafiz', 'voice'], ['Jia Wen', 'note']] as $i => [$name, $kind])
                            <div class="toast" style="--d:{{ $i * .5 + .3 }}s">
                                @if ($kind === 'phone')
                                    <img src="{{ asset('images/kecil-gerbang.webp') }}" alt="" loading="lazy">
                                @elseif ($kind === 'voice')
                                    <span class="bg-terra text-white"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><path d="M3 8v4M7 4v12M11 7v6M15 3v14"/></svg></span>
                                @else
                                    <span class="bg-sage text-white"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h12M4 10h12M4 14h7"/></svg></span>
                                @endif
                                <b class="font-semibold">{{ $name }}</b>
                                <span class="ml-auto !w-auto font-mono text-sm text-muted">{{ ['14 / 15', '0:24', '20:41'][$i] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <x-marketing.step-text n="2" />
            </li>
            <li data-rise>
                <div class="step bg-ink">
                    <div class="zip" data-play>
                        @foreach (['orkid', 'kek', 'melati', 'inai', 'tabur'] as $i => $image)
                            <img src="{{ asset("images/kecil-$image.webp") }}" alt="" loading="lazy" style="--i:{{ $i }}">
                        @endforeach
                        <div class="zip-file"><b class="font-semibold">aiman-farah.zip</b><span>{{ __('steps.zip') }}</span><i></i></div>
                    </div>
                </div>
                <x-marketing.step-text n="3" />
            </li>
        </ol>
    </div>
</section>
