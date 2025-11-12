<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'sku',
        'base_price',
        'stock',
        'is_active',

        // Nuevos campos
        'category_id',
        'discount_price',
        'on_sale',
        'featured',
        'product_details'
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_active' => 'boolean',
        'on_sale' => 'boolean',
        'featured' => 'boolean',
    ];

    // ---------- RELACIONES ----------

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function hasVariations(): bool
    {
        return $this->variations()->exists();
    }

    // ---------- SCOPES PARA SEARCH AVANZADO ----------

    public function scopeSearch(Builder $query, $search = null)
    {
        if (!$search) return $query;

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('description', 'like', "%$search%")
              ->orWhere('sku', 'like', "%$search%");
        });
    }

    public function scopePriceBetween(Builder $query, $min = null, $max = null)
    {
        if ($min) $query->where('base_price', '>=', $min);
        if ($max) $query->where('base_price', '<=', $max);

        return $query;
    }

    public function scopeActive(Builder $query, $active = null)
    {
        if ($active !== null)
            return $query->where('is_active', $active);

        return $query;
    }

    public function scopeHasVariations(Builder $query, $flag = null)
    {
        if ($flag === null) return $query;

        return $flag
            ? $query->whereHas('variations')
            : $query->whereDoesntHave('variations');
    }

    public function scopeOrderByFilter(Builder $query, $orderBy = null)
    {
        return match ($orderBy) {
            'price_asc'  => $query->orderBy('base_price', 'asc'),
            'price_desc' => $query->orderBy('base_price', 'desc'),
            'newest'     => $query->latest(),
            'oldest'     => $query->oldest(),
            default      => $query->latest(),
        };
    }
}
