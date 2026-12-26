@extends('layouts.app')
@section('title', 'FAQ, Care & Sizing Guide — VisionCraft Eyewear')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">FAQ, Lens Care &amp; Sizing Guide</h1>
        <p class="mt-2 text-slate-600">Everything you need to know about choosing, caring for, and returning your frames.</p>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900">How do I read frame measurements?</h2>
            <p class="mt-2 text-sm text-slate-600">Frames list three numbers in millimeters—for example <strong>52–18–145</strong>: lens width (52mm), bridge width (18mm), and temple arm length (145mm).</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900">How should I clean anti-reflective lenses?</h2>
            <p class="mt-2 text-sm text-slate-600">Rinse under lukewarm water, apply a drop of mild lens spray, and wipe gently with a clean microfiber cloth. Avoid paper towels or household glass cleaners.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900">What is your return &amp; warranty policy?</h2>
            <p class="mt-2 text-sm text-slate-600">Enjoy 30-day free returns and a 1-year warranty against frame manufacturing defects and lens coating peeling.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900">How do I submit my prescription?</h2>
            <p class="mt-2 text-sm text-slate-600">Sign in to <strong>My Account &rarr; Prescriptions</strong> to enter your OD/OS/PD values or upload a photo/PDF from your optometrist.</p>
        </div>
    </div>
</div>
@endsection
