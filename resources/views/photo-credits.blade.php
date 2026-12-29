<x-layout :title="__('Photo credits')">
    <h1 class="page-title">{{ __('Photo credits') }}</h1>
    <p class="mt-3 text-xl">{{ __('These free photos are only examples.') }}</p>

    {{-- The license asks for the name of the photographer, a link, and a note that the photo was changed. --}}
    <ul dir="ltr" class="mt-6 columns-1 gap-10 sm:columns-2">
        @foreach (config('photos') as $photo)
            <li class="mb-3 break-inside-avoid"><a href="{{ $photo['url'] }}" class="link">{{ $photo['title'] }}</a>, {{ $photo['author'] }}</li>
        @endforeach
    </ul>
    <p dir="ltr" class="mt-6">The house on the home page and the About us page is our own photo. The big house on the login page is a picture from the internet, and we do not know who made it. All other photos: <a href="https://creativecommons.org/licenses/by/2.0/" class="link">CC BY 2.0</a>, from Flickr through Open Images. We cut them to size.</p>
</x-layout>
