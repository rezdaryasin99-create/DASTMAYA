<?php

namespace App\Http\Requests;

/**
 * The same rules as a new property, but it must be your own property.
 */
class UpdatePropertyRequest extends StorePropertyRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('property'));
    }
}
