<x-layouts.marketing :title="__('error.404')" :index="false">
    <section class="wrap flex min-h-[72svh] flex-col items-start justify-center gap-8 py-24">
        <h1 class="display text-5xl sm:text-7xl">{{ __('error.404') }}</h1>
        <a href="{{ lroute('home') }}" class="btn btn-ink">{{ __('upcoming.back') }}</a>
    </section>
</x-layouts.marketing>
