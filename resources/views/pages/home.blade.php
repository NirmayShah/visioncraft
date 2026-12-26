@extends('layouts.app')
@section('title', 'VisionCraft — Modern Eyeglasses & Sunglasses')

@section('content')
<section class="relative bg-brand-900 text-white overflow-hidden">
    <img src="{{ asset('images/hero-eyewear.jpg') }}" alt="VisionCraft eyewear hero" class="absolute inset-0 w-full h-full object-cover opacity-55">
    <div class="absolute inset-0 bg-gradient-to-r from-brand-900/95 via-brand-900/75 to-transparent"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-semibold uppercase tracking-wider mb-4">
            Prescription-Ready Eyewear
        </span>
        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight max-w-2xl">
            See sharper. Look effortless.
        </h1>
        <p class="mt-4 text-lg text-blue-100 max-w-xl">
            Explore handcrafted eyeglasses, polarized sunglasses, and blue-light blockers fitted with precision lenses and backed by our optometrists.
        </p>
        <div class="mt-8 flex flex-wrap gap-4">
            <a href="{{ route('products.index') }}" class="px-6 py-3 rounded-xl bg-white text-brand-900 font-semibold hover:bg-blue-50">Shop All Frames</a>
            <a href="{{ route('eye-exam') }}" class="px-6 py-3 rounded-xl border border-white/40 text-white font-semibold hover:bg-white/10">Book Free Eye Exam</a>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="flex items-end justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Shop by Type</h2>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-brand-600 hover:underline">View all &rarr;</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="bg-white rounded-xl border border-slate-200 p-4 text-center hover:border-brand-500 hover:shadow-sm transition">
                <div class="font-semibold text-sm text-slate-900">{{ $category->name }}</div>
            </a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="flex items-end justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Featured Frames</h2>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-brand-600 hover:underline">Explore catalog &rarr;</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($featuredProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</section>
@endsection
