@php
    $firstVariant = $product->variants->first();
    $img = $firstVariant?->images[0] ?? null;
@endphp
<a href="{{ route('products.show', $product->slug) }}" class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition">
    <div class="aspect-[4/3] bg-slate-100 flex items-center justify-center overflow-hidden">
        @if($img)
            <img src="{{ asset($img) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-36 h-12 rounded-full border-4 border-slate-700 opacity-70 group-hover:scale-105 transition"></div>
        @endif
    </div>
    <div class="p-4">
        <div class="text-xs font-medium uppercase tracking-wider text-brand-600">
            {{ $product->category->name ?? 'Eyewear' }}
        </div>
        <h3 class="mt-1 font-semibold text-slate-900 group-hover:text-brand-600">{{ $product->name }}</h3>
        <div class="mt-1 text-xs text-slate-500 capitalize">{{ $product->frame_shape }} · {{ $product->material }}</div>
        <div class="mt-3 flex items-center justify-between">
            <span class="font-bold text-slate-900">${{ number_format($product->base_price, 2) }}</span>
            <span class="text-xs text-brand-600 font-medium">View Details &rarr;</span>
        </div>
    </div>
</a>
