@props(['name', 'label', 'type' => 'text', 'value' => null])

{{-- One label, one box and its error message. A password is never put back in the box. --}}
@php($text = old($name, $value))
<div>
    <label for="{{ $name }}" class="mb-1 block font-medium">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           @if ($type !== 'password') value="{{ is_array($text) ? '' : $text }}" @endif
           {{ $attributes->merge(['class' => 'input']) }}>
    <x-field-error :name="$name" />
</div>
