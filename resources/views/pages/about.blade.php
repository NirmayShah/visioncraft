@extends('layouts.app')
@section('title', 'About Us — VisionCraft Eyewear')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-12">
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-brand-600">Our Story</span>
            <h1 class="mt-2 text-4xl font-bold text-slate-900">Crafted for clarity, built to last.</h1>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                VisionCraft started with a simple belief: prescription eyewear should feel personal, honest, and beautifully engineered.
                Every frame is sculpted from lightweight titanium or plant-based Italian acetate and fitted with precision-cut lenses verified by licensed optometrists.
            </p>
            <div class="mt-6 flex gap-3">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-xl bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Explore Frames</a>
                <a href="{{ route('eye-exam') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 text-sm font-semibold hover:border-brand-500">Book Eye Exam</a>
            </div>
        </div>
        <div class="rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
            <img src="{{ asset('images/about-studio.jpg') }}" alt="VisionCraft optical studio workbench" class="w-full h-full object-cover">
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-slate-900">Optical Precision</h3>
            <p class="mt-2 text-sm text-slate-600">Every prescription is double-checked by our in-house optical lab before dispatch.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-slate-900">Honest Pricing</h3>
            <p class="mt-2 text-sm text-slate-600">Direct-to-customer design lets us offer titanium and acetate frames without retail markups.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-slate-900">Sustainable Materials</h3>
            <p class="mt-2 text-sm text-slate-600">Recyclable packaging and bio-acetate frames that minimize environmental impact.</p>
        </div>
    </section>
</div>
@endsection
