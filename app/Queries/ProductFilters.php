<?php

namespace App\Queries;

use Illuminate\Database\Eloquent\Builder;

readonly class ProductFilters
{
    public function __construct(
        private ?string $q,
        private ?float $priceFrom,
        private ?float $priceTo,
        private ?int $categoryId,
        private ?bool $inStock,
        private ?float $ratingFrom,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            q: $data['q'] ?? null,
            priceFrom: isset($data['price_from']) ? (float) $data['price_from'] : null,
            priceTo: isset($data['price_to']) ? (float) $data['price_to'] : null,
            categoryId: isset($data['category_id']) ? (int) $data['category_id'] : null,
            inStock: array_key_exists('in_stock', $data) ? (bool) $data['in_stock'] : null,
            ratingFrom: isset($data['rating_from']) ? (float) $data['rating_from'] : null,
        );
    }

    public function apply(Builder $query): Builder
    {
        return $query
            ->when($this->q !== null, fn (Builder $query) => $query->where('name', 'like', $this->like($this->q)))
            ->when($this->priceFrom !== null, fn (Builder $query) => $query->where('price', '>=', $this->priceFrom))
            ->when($this->priceTo !== null, fn (Builder $query) => $query->where('price', '<=', $this->priceTo))
            ->when($this->categoryId !== null, fn (Builder $query) => $query->where('category_id', $this->categoryId))
            ->when($this->inStock !== null, fn (Builder $query) => $query->where('in_stock', $this->inStock))
            ->when($this->ratingFrom !== null, fn (Builder $query) => $query->where('rating', '>=', $this->ratingFrom));
    }

    private function like(string $value): string
    {
        return '%'.addcslashes($value, '\\%_').'%';
    }
}
