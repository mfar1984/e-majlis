@props(['n'])
<div class="mt-6 flex gap-4">
    <span class="pt-1 font-mono text-[15px] text-terra">0{{ $n }}</span>
    <div>
        <h3 class="text-2xl font-semibold tracking-tight">{{ __("steps.$n.title") }}</h3>
        <p class="mt-2 text-[17px] text-muted">{{ __("steps.$n.body") }}</p>
    </div>
</div>
