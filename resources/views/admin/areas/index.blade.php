<x-layout :title="__('Areas')">
    <h1 class="page-title">{{ __('Areas') }}</h1>
    <p class="mt-2 max-w-xl text-soft">{{ __('Properties and buyers choose from this one list, so the same area is always written the same way.') }}</p>

    <form method="POST" action="{{ route('admin.areas.store') }}" class="mt-6 grid max-w-3xl items-start gap-3 sm:grid-cols-[1fr_1fr_1fr_auto]">
        @csrf
        <x-field name="name" :label="__('Name in English')" required />
        <x-field name="name_ku" :label="__('Name in Kurdish')" dir="rtl" />
        <x-field name="name_ar" :label="__('Name in Arabic')" dir="rtl" />
        <button type="submit" class="btn sm:mt-7">{{ __('Add') }}</button>
    </form>

    <x-field-error name="area" />

    <ul class="mt-6 max-w-xl divide-y divide-line border-y border-line">
        @foreach ($areas as $area)
            <li class="flex items-center gap-4 py-2">
                <span class="me-auto font-medium">{{ $area->label() }}</span>
                <span class="text-soft">{{ __('Properties: :count', ['count' => $area->properties_count]) }}</span>
                <form method="POST" action="{{ route('admin.areas.destroy', $area) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="link cursor-pointer" aria-label="{{ __('Delete') }} {{ $area->label() }}">{{ __('Delete') }}</button>
                </form>
            </li>
        @endforeach
    </ul>
</x-layout>
