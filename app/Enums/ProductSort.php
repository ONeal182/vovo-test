<?php

namespace App\Enums;

use Illuminate\Database\Eloquent\Builder;

enum ProductSort: string
{
    case PriceAsc = 'price_asc';
    case PriceDesc = 'price_desc';
    case RatingDesc = 'rating_desc';
    case Newest = 'newest';

    public function apply(Builder $query): Builder
    {
        return match ($this) {
            self::PriceAsc => $query->orderBy('price')->orderByDesc('id'),
            self::PriceDesc => $query->orderByDesc('price')->orderByDesc('id'),
            self::RatingDesc => $query->orderByDesc('rating')->orderByDesc('id'),
            self::Newest => $query->orderByDesc('created_at')->orderByDesc('id'),
        };
    }
}
