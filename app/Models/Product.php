<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'price',
        'description',
        'image',
        'addons',
        'labour_charges',
        'status',
        'category_id',
        'slug',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'addons' => 'array',
            'status' => 'boolean',
        ];
    }

    /**
     * Additional images uploaded for this product.
     */
    public function images(): HasMany
    {
        return $this->hasMany(MultiImage::class);
    }
    /**
     * The category that owns the product.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
