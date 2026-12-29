<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Property extends Model
{
    use HasFactory;

    public const TYPES = ['land', 'house'];

    public const STATUSES = ['offered', 'available', 'sold', 'archived'];

    protected $fillable = [
        'description', 'type', 'area_id', 'owner_id', 'address',
        'price', 'bedrooms', 'bathrooms', 'size_m2', 'status', 'street_width_m',
    ];

    protected function casts(): array
    {
        return ['checked_at' => 'datetime'];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Owner::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function buyerRequests(): BelongsToMany
    {
        return $this->belongsToMany(BuyerRequest::class)->withPivot('notified_at');
    }

    /** For example "Land in Gulan", in the language of the page. */
    public function title(): string
    {
        $text = $this->type === 'house' ? 'House in :area' : 'Land in :area';

        return __($text, ['area' => $this->area->label()]);
    }

    public function sizeText(): string
    {
        return __(':size m²', ['size' => number_format($this->size_m2)]);
    }

    public function priceText(): string
    {
        // \u{200E} is an invisible mark. It keeps the $ on the left inside Kurdish and Arabic text.
        return "\u{200E}$".number_format($this->price);
    }

    /** The search box: use only the filters that are filled in. */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['area_id'] ?? null, fn ($query, $area) => $query->where('area_id', $area))
            ->when($filters['min_size_m2'] ?? null, fn ($query, $size) => $query->where('size_m2', '>=', $size))
            ->when($filters['max_price'] ?? null, fn ($query, $max) => $query->where('price', '<=', $max));
    }

    /** Which properties fit this buyer? */
    public function scopeMatching(Builder $query, BuyerRequest $buyerRequest): void
    {
        $query
            ->where('status', 'available')
            ->where('type', $buyerRequest->type)
            ->when($buyerRequest->area_id, fn ($query, $area) => $query->where('area_id', $area))
            ->when($buyerRequest->min_size_m2, fn ($query, $size) => $query->where('size_m2', '>=', $size))
            ->when($buyerRequest->max_price, fn ($query, $max) => $query->where('price', '<=', $max));
    }
}
