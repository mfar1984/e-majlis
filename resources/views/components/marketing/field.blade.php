@props(['name', 'value' => '', 'errors', 'area' => false, 'type' => 'text', 'label' => __("ticket.$name")])
@php($wrong = $errors->has($name))
<label class="field content-start">{{ $label }}
    @if ($area)
        <textarea name="{{ $name }}" rows="6" @if ($wrong) aria-invalid="true" aria-describedby="ralat-{{ $name }}" @endif {{ $attributes }}>{{ $value }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" @if ($wrong) aria-invalid="true" aria-describedby="ralat-{{ $name }}" @endif {{ $attributes }}>
    @endif
    @if ($wrong)
        <span id="ralat-{{ $name }}" class="font-medium text-terra-deep">{{ __("ticket.error.$name") }}</span>
    @endif
</label>
