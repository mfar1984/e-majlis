@props(['n'])
<div class="mt-6 flex gap-4">
    <span class="t-3 text-terra">{{ $n }}</span>
    <div>
        <h3 class="t-3">{{ __("steps.$n.title") }}</h3>
        <p class="t-body mt-2 text-muted">{{ __("steps.$n.body") }}</p>
    </div>
</div>
