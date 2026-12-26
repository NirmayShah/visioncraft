<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->wishlistItems()->with('product.variants')->latest()->get();
        return response()->json(['success' => true, 'data' => $items]);
    }

    public function toggle(Request $request, int $productId)
    {
        Product::findOrFail($productId);
        $existing = $request->user()->wishlistItems()->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            return response()->json(['success' => true, 'message' => 'Removed from wishlist.', 'saved' => false]);
        }

        $request->user()->wishlistItems()->create(['product_id' => $productId]);
        return response()->json(['success' => true, 'message' => 'Saved to wishlist.', 'saved' => true], 201);
    }
}
