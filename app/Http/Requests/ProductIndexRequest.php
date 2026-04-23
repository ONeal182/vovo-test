<?php

namespace App\Http\Requests;

use App\Validation\ProductIndexValidation;
use Illuminate\Foundation\Http\FormRequest;

class ProductIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(ProductIndexValidation::normalize($this->query()));
    }

    public function rules(): array
    {
        return ProductIndexValidation::rules();
    }
}
