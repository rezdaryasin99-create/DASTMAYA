<?php

namespace App\Http\Requests;

use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Property::class);
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in(Property::TYPES)],
            'status' => ['required', Rule::in(Property::STATUSES)],
            'area_id' => ['required', 'integer', 'exists:areas,id'],
            'owner_id' => ['required', 'integer', 'exists:owners,id'],
            'address' => ['required', 'string', 'max:255'],
            'size_m2' => ['required', 'integer', 'min:1', 'max:4000000000'],
            'street_width_m' => ['nullable', 'integer', 'between:1,200'],
            'price' => ['required', 'integer', 'min:1', 'max:4000000000'],
            'bedrooms' => ['nullable', 'required_if:type,house', 'prohibited_if:type,land', 'integer', 'between:0,50'],
            'bathrooms' => ['nullable', 'required_if:type,house', 'prohibited_if:type,land', 'integer', 'between:0,50'],
            'features' => ['nullable', 'array'],
            'features.*' => ['integer', 'exists:features,id'],
            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'price.min' => __('The price must be more than zero.'),
            'area_id.required' => __('Choose an area.'),
            'owner_id.required' => __('Choose the owner.'),
            'bedrooms.required_if' => __('A house needs the number of bedrooms.'),
            'bathrooms.required_if' => __('A house needs the number of bathrooms.'),
            'bedrooms.prohibited_if' => __('Land has no bedrooms. Leave this empty.'),
            'bathrooms.prohibited_if' => __('Land has no bathrooms. Leave this empty.'),
            'photos.*.image' => __('Every photo must be a picture file.'),
            'photos.*.max' => __('Every photo must be smaller than 4 MB.'),
        ];
    }
}
