<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'product_details' => 'nullable|string', // HTML permitido

            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($this->route('product'))
            ],

            'category_id' => 'required|exists:categories,id',

            'base_price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lte:base_price',

            'on_discount' => 'boolean',
            'featured' => 'boolean',

            'stock' => 'required|integer|min:0',
            'is_active' => 'boolean',

            // Imágenes
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            // Variaciones
            'variations' => 'nullable|array',
            'variations.*.name' => 'required|string|max:100',
            'variations.*.values' => 'required|array|min:1',
            'variations.*.values.*.value' => 'required|string|max:100',
            'variations.*.values.*.price_adjustment' => 'required|numeric',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre del producto es obligatorio.',
            'sku.required' => 'El SKU es obligatorio.',
            'sku.unique' => 'Este SKU ya está registrado.',

            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',

            'base_price.required' => 'El precio base es obligatorio.',
            'base_price.numeric' => 'El precio base debe ser un número.',

            'discount_price.numeric' => 'El precio de descuento debe ser un número.',
            'discount_price.lte' => 'El precio de descuento debe ser menor o igual al precio base.',

            'stock.required' => 'El stock es obligatorio.',
            'images.*.image' => 'Los archivos deben ser imágenes.',
            'images.*.max' => 'Las imágenes no deben superar los 2MB.',
            'variations.*.values.*.value.required' => 'El valor de la variación es obligatorio.',
        ];
    }
}
