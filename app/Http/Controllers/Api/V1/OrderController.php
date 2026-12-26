<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(protected CartService $cartService) {}

    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('items.variant.product', 'items.lensPackage')
            ->latest()
            ->paginate(10);

        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function show(Request $request, string $orderNumber)
    {
        $order = $request->user()
            ->orders()
            ->with('items.variant.product', 'items.lensPackage', 'items.prescription')
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return response()->json(['success' => true, 'data' => $order]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_address' => ['required', 'array'],
            'shipping_address.full_name' => ['required', 'string', 'max:120'],
            'shipping_address.line1' => ['required', 'string', 'max:200'],
            'shipping_address.city' => ['required', 'string', 'max:100'],
            'shipping_address.state' => ['required', 'string', 'max:100'],
            'shipping_address.postal_code' => ['required', 'string', 'max:20'],
            'shipping_address.country' => ['required', 'string', 'max:60'],
            'shipping_address.phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:cod,card,upi'],
            'payment_ref' => ['nullable', 'string', 'max:120'],
        ]);

        $cart = $this->cartService->resolveCart($request);
        $summary = $this->cartService->summarize($cart);

        if ($summary['item_count'] === 0) {
            return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 400);
        }

        $order = DB::transaction(function () use ($request, $cart, $summary, $data) {
            $order = Order::create([
                'order_number' => 'VC-' . strtoupper(Str::random(8)),
                'user_id' => $request->user()->id,
                'coupon_id' => $cart->coupon_id,
                'status' => $data['payment_method'] === 'cod' ? 'processing' : 'pending',
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'tax' => $summary['tax'],
                'shipping_fee' => $summary['shipping_fee'],
                'total' => $summary['total'],
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'payment_ref' => $data['payment_ref'] ?? null,
                'payment_status' => $data['payment_method'] === 'cod' ? 'unpaid' : 'pending',
            ]);

            foreach ($summary['items'] as $item) {
                $variant = $item->variant()->lockForUpdate()->first();
                if ($variant->stock_qty < $item->quantity) {
                    abort(422, "Insufficient stock for SKU {$variant->sku}.");
                }
                $variant->decrement('stock_qty', $item->quantity);

                $order->items()->create([
                    'variant_id' => $variant->id,
                    'lens_package_id' => $item->lens_package_id,
                    'prescription_id' => $item->prescription_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => round((float) $item->unit_price * $item->quantity, 2),
                ]);
            }

            $cart->items()->delete();
            $cart->update(['coupon_id' => null]);

            return $order->load('items.variant.product', 'items.lensPackage');
        });

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'data' => $order,
        ], 201);
    }
}
