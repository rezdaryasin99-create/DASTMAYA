{{-- One button for each language in config/dastpak.php. --}}
<div class="flex overflow-hidden rounded-md border border-line" role="group" aria-label="{{ __('Language') }}">
    @foreach (config('dastpak.languages') as $code => $language)
        <a href="{{ route('language', $code) }}" lang="{{ $code }}"
           @if (app()->isLocale($code)) aria-current="true" @endif
           @class(['px-3 py-2', 'bg-accent font-medium text-white' => app()->isLocale($code), 'hover:bg-wash' => ! app()->isLocale($code)])>{{ $language['name'] }}</a>
    @endforeach
</div>
