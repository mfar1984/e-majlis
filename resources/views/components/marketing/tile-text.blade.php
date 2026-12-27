@props(['name'])
<div class="p-7 pb-0">
    <h3 class="t-3">{{ __("features.$name.title") }}</h3>
    <p {{ $attributes->merge(['class' => 'mt-2 t-body max-w-[30em]']) }}>{{ __("features.$name.body") }}</p>
</div>
