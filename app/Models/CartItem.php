<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['cart_id', 'variant_id', 'lens_package_id', 'prescription_id', 'quantity', 'unit_price'];

    protected function casts(): array
    {
        return ['unit_price' => 'decimal:2', 'quantity' => 'integer'];
    }

    public function cart() { return $this->belongsTo(Cart::class); }
    public function variant() { return $this->belongsTo(ProductVariant::class, 'variant_id'); }
    public function lensPackage() { return $this->belongsTo(LensPackage::class); }
    public function prescription() { return $this->belongsTo(Prescription::class); }
}
