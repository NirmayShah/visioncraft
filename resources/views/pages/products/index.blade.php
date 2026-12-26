@extends('layouts.app')
@section('title', 'Products — VisionCraft Eyewear')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-900">Shop Eyewear</h1>
        <p class="mt-1 text-slate-600">Browse by product type, frame shape, and material.</p>
    </div>

    <div class="flex flex-wrap gap-2 mb-8">
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-full text-sm font-medium border {{ ! $activeCategory ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700 border-slate-300 hover:border-brand-500' }}">
            All Types
        </a>
        @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded-full text-sm font-medium border {{ $activeCategory === $category->slug ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700 border-slate-300 hover:border-brand-500' }}">
                {{ $category->name }} ({{ $category->products_count }})
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            @include('components.product-card', ['product' => $product])
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                No frames matched your filters. Try another category.
            </div>
        @endforelse
    </div>

    <div class="mt-10">{{ $products->links() }}</div>
</div>
@endsection
