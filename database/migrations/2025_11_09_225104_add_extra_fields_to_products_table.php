<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Relación con categorías
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->nullOnDelete();

            // Campos nuevos
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->boolean('on_sale')->default(false);
            $table->boolean('featured')->default(false);
            $table->text('product_details')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['category_id', 'discount_price', 'on_sale', 'featured', 'product_details']);
        });
    }
};
