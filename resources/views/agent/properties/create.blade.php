<x-layout :title="__('New property')">
    <h1 class="page-title mb-6">{{ __('New property') }}</h1>

    <form method="POST" action="{{ route('agent.properties.store') }}" enctype="multipart/form-data">
        @csrf
        @include('agent.properties._form')
    </form>
</x-layout>
