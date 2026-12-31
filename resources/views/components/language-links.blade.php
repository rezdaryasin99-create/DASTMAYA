{{-- One button for each language in config/dastmaya.php. --}}
<div class="flex overflow-hidden rounded-md border border-line" role="group" aria-label="{{ __('Language') }}">
    @foreach (config('dastmaya.languages') as $code => $language)
        <a href="{{ route('language', $code) }}" lang="{{ $code }}"
           @if (app()->isLocale($code)) aria-current="true" @endif
           @class(['px-1 py-2 text-sm sm:px-3 sm:text-base', 'bg-accent font-medium text-white' => app()->isLocale($code), 'hover:bg-wash' => ! app()->isLocale($code)])>{{ $language['name'] }}</a>
    @endforeach
</div>
