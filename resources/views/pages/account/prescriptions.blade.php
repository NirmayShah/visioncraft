@extends('layouts.app')
@section('title', 'Saved Prescriptions — VisionCraft Eyewear')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-6">Saved Prescriptions</h1>
    <div class="space-y-4">
        @forelse($prescriptions as $rx)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 flex items-center justify-between">
                <div>
                    <div class="font-semibold text-slate-900">{{ $rx->label }}</div>
                    <div class="text-xs text-slate-500">PD: {{ $rx->pd ?? 'N/A' }} · Status: {{ $rx->verification_status }}</div>
                </div>
                <span class="text-xs uppercase font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $rx->verification_status }}</span>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">No saved prescriptions yet.</div>
        @endforelse
    </div>
</div>
@endsection
