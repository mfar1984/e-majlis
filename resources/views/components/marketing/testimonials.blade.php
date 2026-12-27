@if ($testimonials = config('site.testimonials'))
    <section class="wrap pb-24 lg:pb-36">
        <h2 class="display text-[clamp(2.6rem,5.4vw,5.5rem)]">{{ __('testimonials.title') }}</h2>
        <div class="mt-14 grid gap-6 md:grid-cols-3">
            @foreach ($testimonials as $testimonial)
                <figure class="bg-white p-4 pb-7 shadow-lg">
                    <img src="{{ asset('images/kecil-'.$testimonial['image'].'.webp') }}" alt="" loading="lazy" class="aspect-square w-full object-cover">
                    <blockquote class="mt-5 text-lg">{{ $testimonial['quote'] }}</blockquote>
                    <figcaption class="mt-4 text-muted">{{ $testimonial['name'] }}, {{ $testimonial['event'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </section>
@endif
