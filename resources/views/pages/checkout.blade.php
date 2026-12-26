@extends('layouts.app')
@section('title', 'Checkout — VisionCraft Eyewear')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    form: {
        shipping_address: { full_name: '', line1: '', city: '', state: '', postal_code: '', country: 'IN', phone: '' },
        payment_method: 'cod'
    },
    message: '',
    async placeOrder() {
        this.message = 'Placing order...';
        try {
            const res = await window.axios.post('/api/v1/orders', this.form);
            this.message = 'Order confirmed: ' + res.data.data.order_number;
        } catch (e) {
            this.message = e.response?.data?.message || 'Please sign in and complete all fields.';
        }
    }
}">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Checkout</h1>
    <form @submit.prevent="placeOrder()" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h2 class="text-lg font-semibold text-slate-900">Shipping Address</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input x-model="form.shipping_address.full_name" required placeholder="Full Name" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.phone" required placeholder="Phone Number" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.line1" required placeholder="Street Address" class="sm:col-span-2 rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.city" required placeholder="City" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.state" required placeholder="State" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.postal_code" required placeholder="Postal Code" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.shipping_address.country" required placeholder="Country Code (IN/US)" class="rounded-lg border-slate-300 text-sm">
        </div>

        <h2 class="text-lg font-semibold text-slate-900 pt-4">Payment Method</h2>
        <select x-model="form.payment_method" class="w-full rounded-lg border-slate-300 text-sm">
            <option value="cod">Cash on Delivery</option>
            <option value="card">Credit / Debit Card</option>
            <option value="upi">UPI</option>
        </select>

        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">Place Order</button>
        <p x-show="message" x-text="message" class="text-sm font-medium text-brand-700"></p>
    </form>
</div>
@endsection
