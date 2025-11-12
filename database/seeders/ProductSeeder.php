<?php
namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariation;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Producto 1: Camiseta con variaciones
        $product1 = Product::create([
            'name' => 'Camiseta Básica',
            'description' => 'Camiseta de algodón 100%, cómoda y versátil para uso diario.',
            'sku' => 'CAM-001',
            'base_price' => 25.00,
            'stock' => 50,
            'is_active' => true,
        ]);

        // Variación de Color
        $colorVariation = ProductVariation::create([
            'product_id' => $product1->id,
            'name' => 'Color',
        ]);

        $colorVariation->values()->createMany([
            ['value' => 'Rojo', 'price_adjustment' => 0],
            ['value' => 'Azul', 'price_adjustment' => 0],
            ['value' => 'Negro', 'price_adjustment' => 2.00],
            ['value' => 'Blanco', 'price_adjustment' => 0],
        ]);

        // Variación de Talla
        $sizeVariation = ProductVariation::create([
            'product_id' => $product1->id,
            'name' => 'Talla',
        ]);

        $sizeVariation->values()->createMany([
            ['value' => 'S', 'price_adjustment' => 0],
            ['value' => 'M', 'price_adjustment' => 0],
            ['value' => 'L', 'price_adjustment' => 3.00],
            ['value' => 'XL', 'price_adjustment' => 5.00],
        ]);

        // Producto 2: Zapatos deportivos
        $product2 = Product::create([
            'name' => 'Zapatos Deportivos Pro',
            'description' => 'Zapatos deportivos de alto rendimiento con tecnología de amortiguación.',
            'sku' => 'ZAP-001',
            'base_price' => 120.00,
            'stock' => 30,
            'is_active' => true,
        ]);

        $shoeColorVariation = ProductVariation::create([
            'product_id' => $product2->id,
            'name' => 'Color',
        ]);

        $shoeColorVariation->values()->createMany([
            ['value' => 'Negro/Blanco', 'price_adjustment' => 0],
            ['value' => 'Azul/Amarillo', 'price_adjustment' => 10.00],
            ['value' => 'Rojo/Gris', 'price_adjustment' => 10.00],
        ]);

        $shoeSizeVariation = ProductVariation::create([
            'product_id' => $product2->id,
            'name' => 'Talla',
        ]);

        $shoeSizeVariation->values()->createMany([
            ['value' => '38', 'price_adjustment' => 0],
            ['value' => '39', 'price_adjustment' => 0],
            ['value' => '40', 'price_adjustment' => 0],
            ['value' => '41', 'price_adjustment' => 5.00],
            ['value' => '42', 'price_adjustment' => 5.00],
            ['value' => '43', 'price_adjustment' => 8.00],
        ]);

        // Producto 3: Sin variaciones
        Product::create([
            'name' => 'Mochila Clásica',
            'description' => 'Mochila espaciosa con múltiples compartimentos, ideal para el día a día.',
            'sku' => 'MOC-001',
            'base_price' => 45.00,
            'stock' => 20,
            'is_active' => true,
        ]);
    }
}
