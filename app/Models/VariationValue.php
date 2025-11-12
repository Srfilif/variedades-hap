<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VariationValue extends Model
{
    protected $fillable = ['product_variation_id', 'value', 'price_adjustment'];

    protected $casts = ['price_adjustment' => 'decimal:2'];

    public function variation(): BelongsTo
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }
}