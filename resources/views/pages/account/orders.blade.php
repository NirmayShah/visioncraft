@extends('layouts.app')
@section('title', 'My Orders — VisionCraft Eyewear')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Order History</h1>
    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between">
                <div>
                    <div class="font-bold text-slate-900">{{ $order->order_number }}</div>
                    <div class="text-xs text-slate-500">{{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }} item(s)</div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-slate-900">${{ number_format($order->total, 2) }}</div>
                    <div class="text-xs uppercase font-semibold text-brand-600">{{ $order->status }}</div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">No orders yet.</div>
        @endforelse
    </div>
</div>
@endsection
