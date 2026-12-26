<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Prescription;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function show(Request $request)
    {
        $cart = $this->cartService->resolveCart($request);
        return response()->json(['success' => true, 'data' => $this->cartService->summarize($cart)]);
    }

    public function addItem(Request $request)
    {
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'lens_package_id' => ['required', 'integer', 'exists:lens_packages,id'],
            'prescription_id' => ['nullable', 'integer', 'exists:prescriptions,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        // Prevent IDOR: verify prescription belongs to the authenticated user
        if (! empty($data['prescription_id'])) {
            $ownsRx = $request->user() && Prescription::where('id', $data['prescription_id'])
                ->where('user_id', $request->user()->id)
                ->exists();
            if (! $ownsRx) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized prescription reference.',
                ], 403);
            }
        }

        $cart = $this->cartService->resolveCart($request);
        $this->cartService->addItem(
            $cart,
            $data['variant_id'],
            $data['lens_package_id'],
            $data['prescription_id'] ?? null,
            $data['quantity']
        );

        return response()->json([
            'success' => true,
            'message' => 'Item added to cart.',
            'data' => $this->cartService->summarize($cart->fresh()),
        ], 201);
    }

    public function updateItem(Request $request, int $itemId)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:10']]);
        $cart = $this->cartService->resolveCart($request);
        $cart->items()->findOrFail($itemId)->update(['quantity' => $data['quantity']]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated.',
            'data' => $this->cartService->summarize($cart->fresh()),
        ]);
    }

    public function removeItem(Request $request, int $itemId)
    {
        $cart = $this->cartService->resolveCart($request);
        $cart->items()->findOrFail($itemId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed.',
            'data' => $this->cartService->summarize($cart->fresh()),
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $coupon = Coupon::where('code', strtoupper(trim($data['code'])))->where('is_active', true)->first();

        if (! $coupon || ($coupon->expires_at && $coupon->expires_at->isPast())) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.'], 400);
        }

        $cart = $this->cartService->resolveCart($request);
        $cart->update(['coupon_id' => $coupon->id]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon applied.',
            'data' => $this->cartService->summarize($cart->fresh()),
        ]);
    }
}
