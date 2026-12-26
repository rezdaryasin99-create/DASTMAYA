<?php

namespace App\Http\Requests;

use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SearchPropertyRequest extends FormRequest
{
    /** After a bad search, go back to the list without filters. */
    protected $redirectRoute = 'properties.index';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['nullable', Rule::in(Property::TYPES)],
            'area_id' => ['nullable', 'integer', 'exists:areas,id'],
            'min_size_m2' => ['nullable', 'integer', 'min:1'],
            'max_price' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
