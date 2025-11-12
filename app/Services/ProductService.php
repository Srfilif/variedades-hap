<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    public function getAllProducts()
    {
        return Product::with(['primaryImage', 'variations.values', 'category'])
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
    }

    public function getProductWithRelations(int $id): ?Product
    {
        return Product::with(['images', 'variations.values', 'category'])
            ->where('is_active', true)
            ->findOrFail($id);
    }

    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'product_details' => $data['product_details'] ?? null,
                'sku' => $data['sku'],
                'category_id' => $data['category_id'] ?? null,
                'base_price' => $data['base_price'],
                'discount_price' => $data['discount_price'] ?? null,
                'on_discount' => $data['on_discount'] ?? false,
                'featured' => $data['featured'] ?? false,
                'stock' => $data['stock'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Manejar imágenes
            if (isset($data['images'])) {
                $this->handleImages($product, $data['images']);
            }

            // Manejar variaciones
            if (isset($data['variations'])) {
                $this->handleVariations($product, $data['variations']);
            }

            return $product->load(['images', 'variations.values', 'category']);
        });
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {
            $product->update([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'product_details' => $data['product_details'] ?? null,
                'sku' => $data['sku'],
                'category_id' => $data['category_id'] ?? null,
                'base_price' => $data['base_price'],
                'discount_price' => $data['discount_price'] ?? null,
                'on_discount' => $data['on_discount'] ?? false,
                'featured' => $data['featured'] ?? false,
                'stock' => $data['stock'] ?? 0,
                'is_active' => $data['is_active'] ?? true,
            ]);

            // Actualizar imágenes si se envían nuevas
            if (isset($data['images'])) {
                $this->deleteProductImages($product);
                $this->handleImages($product, $data['images']);
            }

            // Actualizar variaciones si se envían nuevas
            if (isset($data['variations'])) {
                $product->variations()->delete();
                $this->handleVariations($product, $data['variations']);
            }

            return $product->fresh(['images', 'variations.values', 'category']);
        });
    }

    public function deleteProduct(Product $product): bool
    {
        return DB::transaction(function () use ($product) {
            $this->deleteProductImages($product);
            return $product->delete();
        });
    }

    protected function handleImages(Product $product, array $images): void
    {
        foreach ($images as $index => $image) {
            $path = $image->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'order' => $index,
                'is_primary' => $index === 0,
            ]);
        }
    }

    protected function handleVariations(Product $product, array $variations): void
    {
        foreach ($variations as $variationData) {
            $variation = ProductVariation::create([
                'product_id' => $product->id,
                'name' => $variationData['name'],
            ]);

            if (isset($variationData['values'])) {
                foreach ($variationData['values'] as $valueData) {
                    $variation->values()->create([
                        'value' => $valueData['value'],
                        'price_adjustment' => $valueData['price_adjustment'] ?? 0,
                    ]);
                }
            }
        }
    }

    protected function deleteProductImages(Product $product): void
    {
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
    }

    public function calculateFinalPrice(Product $product, array $selectedVariations = []): float
    {
        $finalPrice = $product->on_discount && $product->discount_price
            ? $product->discount_price
            : $product->base_price;

        foreach ($selectedVariations as $variationValueId) {
            $variationValue = \App\Models\VariationValue::find($variationValueId);
            if ($variationValue) {
                $finalPrice += $variationValue->price_adjustment;
            }
        }

        return max(0, $finalPrice);
    }
}
