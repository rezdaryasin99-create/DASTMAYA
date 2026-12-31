{{-- The new page and the edit page share these boxes. --}}
<div class="grid max-w-3xl items-start gap-5 sm:grid-cols-2">
    <div>
        <label for="owner_id" class="mb-1 block font-medium">{{ __('Owner') }}</label>
        <select id="owner_id" name="owner_id" required class="input">
            <option value="">{{ __('Choose the owner') }}</option>
            @foreach ($owners as $owner)
                <option value="{{ $owner->id }}" @selected(old('owner_id', $property->owner_id) == $owner->id)>{{ $owner->name }}, <bdi dir="ltr">{{ $owner->phone }}</bdi></option>
            @endforeach
        </select>
        <x-field-error name="owner_id" />
        <a href="{{ route('agent.owners.create') }}" class="link mt-1 inline-block">{{ __('The owner is not in the list') }}</a>
    </div>

    <x-type-choice :selected="$property->type" />
    <x-area-select :areas="$areas" :empty="__('Choose an area')" :selected="$property->area_id" />
    <x-field name="address" :label="__('Address (only the office sees it)')" :value="$property->address" required />
    <x-field name="size_m2" :label="__('Size in m²')" type="number" min="1" :value="$property->size_m2" required />
    <x-field name="street_width_m" :label="__('Street width in meters (if you know it)')" type="number" min="1" max="200" :value="$property->street_width_m" />
    <x-field name="price" :label="__('Price in $')" type="number" min="1" :value="$property->price" required />
    <x-field name="bedrooms" :label="__('Bedrooms (house only)')" type="number" min="0" :value="$property->bedrooms" />
    <x-field name="bathrooms" :label="__('Bathrooms (house only)')" type="number" min="0" :value="$property->bathrooms" />

    <div class="sm:col-span-2">
        <label for="description" class="mb-1 block font-medium">{{ __('Description') }}</label>
        <textarea id="description" name="description" rows="4" dir="auto" required class="input">{{ old('description', $property->description) }}</textarea>
        <x-field-error name="description" />
    </div>

    <fieldset class="sm:col-span-2">
        <legend class="mb-1 font-medium">{{ __('Features') }}</legend>
        {{-- A browser does not send empty checkboxes. So after an error, no "features" means that nothing was checked. --}}
        @php($checked = session()->hasOldInput() ? (array) old('features', []) : $property->features->modelKeys())
        <div class="flex flex-wrap gap-x-6 gap-y-2">
            @foreach ($features as $feature)
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="features[]" value="{{ $feature->id }}" class="size-5 accent-accent"
                           @checked(in_array($feature->id, $checked))>
                    {{ __($feature->name) }}
                </label>
            @endforeach
        </div>
        <x-field-error name="features.*" />
    </fieldset>

    <div class="sm:col-span-2">
        <label for="photos" class="mb-1 block font-medium">{{ __('Add photos (up to 6, each under 4 MB)') }}</label>
        <input id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple class="input">
        <x-field-error name="photos" />
        <x-field-error name="photos.*" />
    </div>

    <div>
        <label for="status" class="mb-1 block font-medium">{{ __('Where is it now?') }}</label>
        <select id="status" name="status" class="input">
            @foreach (\App\Models\Property::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $property->status) === $status)>{{ __("status.$status") }}</option>
            @endforeach
        </select>
        <x-field-error name="status" />
    </div>
</div>

<button type="submit" class="btn mt-6">{{ __('Save property') }}</button>
