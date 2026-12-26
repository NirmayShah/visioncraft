@extends('layouts.app')
@section('title', $product->name . ' — VisionCraft Eyewear')

@php
    $firstImg = $product->variants->first()?->images[0] ?? null;
@endphp

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
    variantId: {{ $product->variants->first()?->id ?? 'null' }},
    lensId: {{ $lensPackages->first()?->id ?? 'null' }},
    qty: 1,
    status: '',
    async addToCart() {
        this.status = 'Adding...';
        try {
            const res = await window.axios.post('/api/v1/cart/items', {
                variant_id: this.variantId,
                lens_package_id: this.lensId,
                quantity: this.qty
            });
            this.status = res.data.message || 'Added to cart!';
        } catch (e) {
            this.status = e.response?.data?.message || 'Could not add item.';
        }
    }
}">
    <nav class="text-xs text-slate-500 mb-6 flex gap-2">
        <a href="{{ route('home') }}" class="hover:text-brand-600">Home</a>
        <span>/</span>
        <a href="{{ route('products.index') }}" class="hover:text-brand-600">Products</a>
        <span>/</span>
        <span class="text-slate-800 font-medium">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="bg-white rounded-2xl border border-slate-200 aspect-[4/3] flex items-center justify-center overflow-hidden">
            @if($firstImg)
                <img src="{{ asset($firstImg) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-64 h-24 rounded-full border-8 border-slate-800 opacity-75"></div>
            @endif
        </div>

        <div>
            <div class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $product->category->name ?? 'Eyewear' }}</div>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $product->name }}</h1>
            <div class="mt-2 text-2xl font-bold text-slate-900">${{ number_format($product->base_price, 2) }}</div>
            <p class="mt-4 text-slate-600">{{ $product->description }}</p>

            <div class="mt-6">
                <label class="block text-sm font-semibold text-slate-800 mb-2">Color Variant</label>
                <div class="flex flex-wrap gap-2">
                    @foreach($product->variants as $variant)
                        <button type="button" @click="variantId = {{ $variant->id }}"
                            :class="variantId === {{ $variant->id }} ? 'border-brand-600 bg-brand-50' : 'border-slate-300 bg-white'"
                            class="px-3 py-2 rounded-lg border text-sm font-medium flex items-center gap-2">
                            <span class="w-3.5 h-3.5 rounded-full border border-slate-300" style="background: {{ $variant->color_hex ?? '#334155' }}"></span>
                            {{ $variant->color_name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-semibold text-slate-800 mb-2">Lens Package</label>
                <div class="space-y-2">
                    @foreach($lensPackages as $lens)
                        <label class="flex items-center justify-between p-3 rounded-xl border border-slate-200 bg-white cursor-pointer hover:border-brand-500">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="lens" value="{{ $lens->id }}" x-model.number="lensId" class="text-brand-600">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-900">{{ $lens->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $lens->description }}</span>
                                </span>
                            </span>
                            <span class="text-sm font-semibold text-slate-900">+${{ number_format($lens->price, 2) }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" @click="addToCart()" class="flex-1 py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">
                    Add to Cart
                </button>
                <a href="{{ route('cart.index') }}" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 font-semibold hover:border-brand-500">View Cart</a>
            </div>
            <p x-show="status" x-text="status" class="mt-3 text-sm font-medium text-brand-700"></p>

            @if($product->dimensions)
                <div class="mt-8 pt-6 border-t border-slate-200 text-sm text-slate-600 flex gap-6">
                    <span>Lens: <strong>{{ $product->dimensions['lens_width'] ?? '-' }}mm</strong></span>
                    <span>Bridge: <strong>{{ $product->dimensions['bridge'] ?? '-' }}mm</strong></span>
                    <span>Temple: <strong>{{ $product->dimensions['temple'] ?? '-' }}mm</strong></span>
                </div>
            @endif
        </div>
    </div>

    @if($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-xl font-bold text-slate-900 mb-6">You May Also Like</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($related as $item)
                    @include('components.product-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
