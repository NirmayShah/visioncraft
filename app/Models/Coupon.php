<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'discount_type', 'discount_value', 'min_order_amount', 'expires_at', 'is_active'];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function calculateDiscount(float $subtotal): float
    {
        if (! $this->is_active || ($this->expires_at && $this->expires_at->isPast()) || $subtotal < $this->min_order_amount) {
            return 0.0;
        }
        return $this->discount_type === 'percent'
            ? round($subtotal * ((float) $this->discount_value / 100), 2)
            : min($subtotal, (float) $this->discount_value);
    }
}
