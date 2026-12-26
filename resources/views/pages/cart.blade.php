@extends('layouts.app')
@section('title', 'Shopping Cart — VisionCraft Eyewear')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    cart: { items: [], subtotal: 0, discount: 0, tax: 0, shipping_fee: 0, total: 0 },
    coupon: '',
    message: '',
    async load() {
        const res = await window.axios.get('/api/v1/cart');
        this.cart = res.data.data;
    },
    async updateQty(item, delta) {
        const next = item.quantity + delta;
        if (next < 1 || next > 10) return;
        const res = await window.axios.patch('/api/v1/cart/items/' + item.id, { quantity: next });
        this.cart = res.data.data;
    },
    async applyCoupon() {
        try {
            const res = await window.axios.post('/api/v1/cart/coupon', { code: this.coupon });
            this.cart = res.data.data;
            this.message = res.data.message;
        } catch (e) {
            this.message = e.response?.data?.message || 'Invalid coupon.';
        }
    },
    async remove(id) {
        const res = await window.axios.delete('/api/v1/cart/items/' + id);
        this.cart = res.data.data;
    }
}" x-init="load()">
    <h1 class="text-3xl font-bold text-slate-900 mb-8">Your Shopping Cart</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            <template x-if="!cart.items.length">
                <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                    Your cart is empty. <a href="{{ route('products.index') }}" class="text-brand-600 font-medium underline">Browse frames</a>
                </div>
            </template>
            <template x-for="item in cart.items" :key="item.id">
                <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <template x-if="item.variant?.images?.[0]">
                            <img :src="'/' + item.variant.images[0]" class="w-20 h-16 rounded-lg object-cover border border-slate-200 bg-slate-100">
                        </template>
                        <div>
                            <div class="font-semibold text-slate-900" x-text="item.variant?.product?.name || 'Frame'"></div>
                            <div class="text-xs text-slate-500" x-text="(item.variant?.color_name || '') + ' · ' + (item.lens_package?.name || '')"></div>
                            <div class="text-sm font-medium mt-1" x-text="'$' + Number(item.unit_price).toFixed(2) + ' each'"></div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="flex items-center border border-slate-300 rounded-lg">
                            <button type="button" @click="updateQty(item, -1)" class="px-2.5 py-1 text-slate-700 hover:bg-slate-100">&minus;</button>
                            <span class="px-2 text-sm font-medium" x-text="item.quantity"></span>
                            <button type="button" @click="updateQty(item, 1)" class="px-2.5 py-1 text-slate-700 hover:bg-slate-100">+</button>
                        </div>
                        <button type="button" @click="remove(item.id)" class="text-sm text-rose-600 hover:underline">Remove</button>
                    </div>
                </div>
            </template>
        </div>

        <aside class="bg-white rounded-2xl border border-slate-200 p-6 h-fit">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Order Summary</h2>
            <div class="space-y-2 text-sm text-slate-600">
                <div class="flex justify-between"><span>Subtotal</span><span x-text="'$' + Number(cart.subtotal).toFixed(2)"></span></div>
                <div class="flex justify-between"><span>Discount</span><span x-text="'-$' + Number(cart.discount).toFixed(2)"></span></div>
                <div class="flex justify-between"><span>Tax</span><span x-text="'$' + Number(cart.tax).toFixed(2)"></span></div>
                <div class="flex justify-between"><span>Shipping</span><span x-text="'$' + Number(cart.shipping_fee).toFixed(2)"></span></div>
                <div class="flex justify-between font-bold text-slate-900 pt-2 border-t"><span>Total</span><span x-text="'$' + Number(cart.total).toFixed(2)"></span></div>
            </div>
            <div class="mt-4 flex gap-2">
                <input x-model="coupon" type="text" placeholder="Coupon (e.g. FIRST15)" class="flex-1 rounded-lg border-slate-300 text-sm">
                <button type="button" @click="applyCoupon()" class="px-3 py-2 rounded-lg bg-slate-900 text-white text-sm">Apply</button>
            </div>
            <p x-show="message" x-text="message" class="mt-2 text-xs text-brand-700"></p>
            <a href="{{ route('checkout.index') }}" class="mt-6 block text-center w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">Proceed to Checkout</a>
        </aside>
    </div>
</div>
@endsection
