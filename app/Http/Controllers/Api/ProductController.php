<?php

namespace App\Http\Controllers\Api;

use App\Enums\ProductSort;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Queries\ProductFilters;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): AnonymousResourceCollection
    {
        $data = $request->validated();
        $query = Product::query()->with('category');

        ProductFilters::fromArray($data)->apply($query);
        ProductSort::tryFrom($data['sort'] ?? '')?->apply($query) ?? ProductSort::Newest->apply($query);

        return ProductResource::collection(
            $query->paginate($data['per_page'] ?? 15)->withQueryString()
        );
    }
}
