<x-layouts.marketing :title="$title" :index="false">
    <section class="wrap flex min-h-[72svh] flex-col items-start justify-center gap-6 py-24">
        <h1 class="display text-5xl sm:text-7xl">{{ $title }}</h1>
        <p class="text-xl text-muted">{{ __('upcoming.body') }}</p>
        <a href="{{ lroute('home') }}" class="btn btn-ink">{{ __('upcoming.back') }}</a>
    </section>
</x-layouts.marketing>
