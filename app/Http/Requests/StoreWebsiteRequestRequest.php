<?php

namespace App\Http\Requests;

/**
 * The same rules as in the office, but a visitor does not need to log in.
 */
class StoreWebsiteRequestRequest extends StoreBuyerRequestRequest
{
    public function authorize(): bool
    {
        return true;
    }
}
