<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'external_id' => ['nullable', 'string', 'max:100', Rule::unique('products', 'external_id')->ignore($productId)],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('products', 'slug')->ignore($productId)],
            'botanical_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'extraction_method' => ['nullable', 'string', 'max:150'],
            'country_of_origin' => ['nullable', 'string', 'max:150'],
            'volume_ml' => ['required', 'numeric', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
