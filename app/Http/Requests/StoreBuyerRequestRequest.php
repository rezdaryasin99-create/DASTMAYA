<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBuyerRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole(Role::Agent, Role::Admin);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[\d+ ]{7,}$/u'],
            'type' => ['required', Rule::in(Property::TYPES)],
            'area_id' => ['nullable', 'integer', 'exists:areas,id'],
            'min_size_m2' => ['nullable', 'integer', 'min:1', 'max:4000000000'],
            'max_price' => ['nullable', 'integer', 'min:1', 'max:4000000000'],
            'language' => ['nullable', Rule::in(array_keys(config('dastmaya.languages')))],
        ];
    }
}
