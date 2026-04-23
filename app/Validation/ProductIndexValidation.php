<?php

namespace App\Validation;

use App\Enums\ProductSort;
use Illuminate\Validation\Rule;

class ProductIndexValidation
{
    public static function normalize(array $input): array
    {
        if (! array_key_exists('in_stock', $input)) {
            return $input;
        }

        $value = filter_var($input['in_stock'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($value === null) {
            return $input;
        }

        return [
            ...$input,
            'in_stock' => $value,
        ];
    }

    public static function rules(): array
    {
        return [
            'q' => ['sometimes', 'string', 'max:255'],
            'price_from' => ['sometimes', 'numeric', 'min:0'],
            'price_to' => ['sometimes', 'numeric', 'min:0', 'gte:price_from'],
            'category_id' => ['sometimes', 'integer', Rule::exists('categories', 'id')],
            'in_stock' => ['sometimes', 'boolean'],
            'rating_from' => ['sometimes', 'numeric', 'min:0', 'max:5'],
            'sort' => ['sometimes', Rule::enum(ProductSort::class)],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
