<x-layout :title="__('New buyer')">
    <h1 class="page-title mb-6">{{ __('What does the buyer want?') }}</h1>

    <form method="POST" action="{{ route('agent.buyer-requests.store') }}" class="max-w-md space-y-5">
        @csrf
        <x-buyer-fields :areas="$areas" />
        <div>
            <label for="language" class="mb-1 block font-medium">{{ __('Language') }}</label>
            <select id="language" name="language" class="input">
                @foreach (config('dastmaya.languages') as $code => $language)
                    <option value="{{ $code }}" @selected(old('language', app()->getLocale()) === $code)>{{ $language['name'] }}</option>
                @endforeach
            </select>
            <x-field-error name="language" />
        </div>
        <button type="submit" class="btn">{{ __('Save buyer') }}</button>
    </form>
</x-layout>
