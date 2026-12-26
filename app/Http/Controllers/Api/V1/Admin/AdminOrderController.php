<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user', 'items.variant.product')->latest()->paginate(20);
        return response()->json(['success' => true, 'data' => $orders]);
    }

    public function updateStatus(Request $request, string $orderNumber)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,processing,shipped,delivered,cancelled'],
        ]);

        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        $order->update(['status' => $data['status']]);

        return response()->json(['success' => true, 'message' => 'Order status updated.', 'data' => $order]);
    }
}
