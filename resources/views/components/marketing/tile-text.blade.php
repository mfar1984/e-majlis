@props(['name'])
<div class="p-7 pb-0">
    <h3 class="text-2xl font-semibold tracking-tight">{{ __("features.$name.title") }}</h3>
    <p {{ $attributes->merge(['class' => 'mt-2 max-w-[30em] text-[17px]']) }}>{{ __("features.$name.body") }}</p>
</div>
