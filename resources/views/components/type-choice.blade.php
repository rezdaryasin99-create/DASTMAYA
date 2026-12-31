@props(['selected' => null, 'any' => false])

{{-- "Land" and "House" as big buttons. The search has no photos, but it also has "Both". --}}
@php($chosen = old('type', $selected))
<fieldset>
    <legend class="mb-2 text-lg font-medium">{{ __('Land or house?') }}</legend>
    <div class="flex gap-3">
        @foreach ($any ? ['' => 'Both', 'land' => 'Land', 'house' => 'House'] : ['land' => 'Land', 'house' => 'House'] as $value => $text)
            <label class="flex-1 cursor-pointer overflow-hidden rounded-lg border-2 border-line bg-white text-center text-lg font-medium has-checked:border-accent has-checked:bg-accent has-checked:text-white has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-accent">
                <input type="radio" name="type" value="{{ $value }}" class="sr-only"
                       @checked(! is_array($chosen) && (string) $chosen === (string) $value)>
                @if (! $any)
                    <img src="{{ asset("images/$value.jpg") }}" alt="" class="aspect-[3/2] w-full object-cover">
                @endif
                <span class="block px-2 py-2.5">{{ __($text) }}</span>
            </label>
        @endforeach
    </div>
    <x-field-error name="type" />
</fieldset>
