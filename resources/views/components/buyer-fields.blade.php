@props(['areas'])

{{-- The office form and the website form ask the same questions. Only the name and phone must be written. --}}
<x-type-choice />
<x-area-select :areas="$areas" :empty="__('Any area')" />
<x-field name="name" :label="__('Name')" required autocomplete="name" />
<x-field name="phone" :label="__('Phone')" type="tel" dir="ltr" required autocomplete="tel" />

<details class="rounded-lg border border-line p-4" @if ($errors->hasAny('min_size_m2', 'max_price')) open @endif>
    <summary class="cursor-pointer font-medium">{{ __('Size and price (only if you want)') }}</summary>
    <div class="mt-4 space-y-5">
        <x-field name="min_size_m2" :label="__('How many m² or more?')" type="number" min="1" />
        <x-field name="max_price" :label="__('How many dollars can you pay?')" type="number" min="1" />
    </div>
</details>
