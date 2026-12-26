<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\LensPackage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartService
{
    public function resolveCart(Request $request): Cart
    {
        if ($request->user()) {
            return Cart::firstOrCreate(['user_id' => $request->user()->id]);
        }

        $sessionId = $request->attributes->get('cart_session_id');
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function addItem(Cart $cart, int $variantId, int $lensPackageId, ?int $prescriptionId, int $quantity): CartItem
    {
        $variant = ProductVariant::with('product')->findOrFail($variantId);
        $lens = LensPackage::findOrFail($lensPackageId);

        if ($variant->stock_qty < $quantity) {
            abort(422, 'Selected frame variant does not have enough stock.');
        }

        $unitPrice = round($variant->effectivePrice() + (float) $lens->price, 2);

        $existing = $cart->items()
            ->where('variant_id', $variant->id)
            ->where('lens_package_id', $lens->id)
            ->where('prescription_id', $prescriptionId)
            ->first();

        if ($existing) {
            $existing->update([
                'quantity' => $existing->quantity + $quantity,
                'unit_price' => $unitPrice,
            ]);
            return $existing->fresh();
        }

        return $cart->items()->create([
            'variant_id' => $variant->id,
            'lens_package_id' => $lens->id,
            'prescription_id' => $prescriptionId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
        ]);
    }

    public function summarize(Cart $cart): array
    {
        $cart->loadMissing(['items.variant.product', 'items.lensPackage', 'items.prescription', 'coupon']);

        $subtotal = $cart->items->sum(fn ($item) => (float) $item->unit_price * $item->quantity);
        $discount = $cart->coupon ? $cart->coupon->calculateDiscount($subtotal) : 0.0;
        $taxable = max(0, $subtotal - $discount);
        $tax = round($taxable * 0.08, 2);
        $shipping = $subtotal >= 100 || $subtotal == 0 ? 0.0 : 9.99;

        return [
            'cart_id' => $cart->id,
            'item_count' => $cart->items->sum('quantity'),
            'items' => $cart->items,
            'coupon_code' => $cart->coupon?->code,
            'subtotal' => round($subtotal, 2),
            'discount' => round($discount, 2),
            'tax' => $tax,
            'shipping_fee' => $shipping,
            'total' => round($taxable + $tax + $shipping, 2),
        ];
    }
}
