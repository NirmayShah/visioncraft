@extends('layouts.app')
@section('title', 'My Account — VisionCraft Eyewear')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-bold text-slate-900">Welcome back, {{ $user->name }}</h1>
    <p class="mt-1 text-slate-600">{{ $user->email }}</p>

    <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-6">
        <a href="{{ route('account.orders') }}" class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-brand-500">
            <div class="text-3xl font-bold text-brand-600">{{ $ordersCount }}</div>
            <div class="mt-1 text-sm font-semibold text-slate-900">Orders</div>
        </a>
        <a href="{{ route('account.prescriptions') }}" class="bg-white rounded-2xl border border-slate-200 p-6 hover:border-brand-500">
            <div class="text-3xl font-bold text-brand-600">{{ $prescriptionsCount }}</div>
            <div class="mt-1 text-sm font-semibold text-slate-900">Saved Prescriptions</div>
        </a>
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="text-3xl font-bold text-brand-600">{{ $wishlistCount }}</div>
            <div class="mt-1 text-sm font-semibold text-slate-900">Wishlist Items</div>
        </div>
    </div>
</div>
@endsection
