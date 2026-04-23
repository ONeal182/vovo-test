<?php

namespace App\Http\Requests;

use App\Enums\ProductSort;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->has('in_stock')) {
            return;
        }

        $value = filter_var($this->query('in_stock'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);

        if ($value !== null) {
            $this->merge(['in_stock' => $value]);
        }
    }

    public function rules(): array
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
