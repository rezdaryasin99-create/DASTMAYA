<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'name_ku', 'name_ar'];

    /** The name in the language of the page. If it is missing, use the English name. */
    public function label(): string
    {
        $name = match (app()->getLocale()) {
            'ckb' => $this->name_ku,
            'ar' => $this->name_ar,
            default => $this->name,
        };

        return $name ?: $this->name;
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function buyerRequests(): HasMany
    {
        return $this->hasMany(BuyerRequest::class);
    }
}
