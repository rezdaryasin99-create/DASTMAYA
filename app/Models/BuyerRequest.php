<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class BuyerRequest extends Model
{
    use HasFactory;

    protected $attributes = ['status' => 'active'];

    protected $fillable = ['name', 'phone', 'type', 'area_id', 'min_size_m2', 'max_price', 'language'];

    protected static function booted(): void
    {
        static::creating(function (BuyerRequest $buyerRequest) {
            $buyerRequest->telegram_token = Str::random(40);
            // The office chooses the language. On the website form, use the language of the page.
            $buyerRequest->language ??= app()->getLocale();
        });
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class)->withPivot('notified_at');
    }

    /** One short line, for example "Land in Gulan, from 200 m², up to $60,000". */
    public function wish(): string
    {
        $wish = __($this->type === 'house' ? 'House in :area' : 'Land in :area', [
            'area' => $this->area?->label() ?? __('any area'),
        ]);

        if ($this->min_size_m2) {
            $wish .= __(', from :size m²', ['size' => $this->min_size_m2]);
        }

        if ($this->max_price) {
            $wish .= __(', up to $:price', ['price' => number_format($this->max_price)]);
        }

        return $wish;
    }

    public function telegramLink(): string
    {
        return 'https://t.me/'.config('services.telegram.username').'?start='.$this->telegram_token;
    }

    /** Which buyers want this property? */
    public function scopeMatching(Builder $query, Property $property): void
    {
        $query
            ->where('status', 'active')
            ->where('type', $property->type)
            ->where(fn ($query) => $query
                ->whereNull('area_id')
                ->orWhere('area_id', $property->area_id))
            ->where(fn ($query) => $query
                ->whereNull('min_size_m2')
                ->orWhere('min_size_m2', '<=', $property->size_m2))
            ->where(fn ($query) => $query
                ->whereNull('max_price')
                ->orWhere('max_price', '>=', $property->price));
    }
}
