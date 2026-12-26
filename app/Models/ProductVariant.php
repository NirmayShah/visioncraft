<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'sku', 'color_name', 'color_hex', 'size',
        'price_override', 'stock_qty', 'images',
    ];

    protected function casts(): array
    {
        return [
            'price_override' => 'decimal:2',
            'stock_qty' => 'integer',
            'images' => 'array',
        ];
    }

    public function product() { return $this->belongsTo(Product::class); }

    public function effectivePrice(): float
    {
        return (float) ($this->price_override ?? $this->product->base_price);
    }
}
