@props(['areas', 'empty', 'selected' => null])

<div>
    <label for="area_id" class="mb-1 block font-medium">{{ __('Area') }}</label>
    <select id="area_id" name="area_id" class="input">
        <option value="">{{ $empty }}</option>
        @foreach ($areas as $area)
            <option value="{{ $area->id }}" @selected(old('area_id', $selected) == $area->id)>{{ $area->label() }}</option>
        @endforeach
    </select>
    <x-field-error name="area_id" />
</div>
