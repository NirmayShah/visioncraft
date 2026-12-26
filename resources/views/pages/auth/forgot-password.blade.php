@extends('layouts.app')
@section('title', 'Forgot Password — VisionCraft Eyewear')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{
    email: '',
    loading: false,
    success: '',
    error: '',
    async submit() {
        this.error = '';
        this.success = '';
        this.loading = true;
        try {
            const res = await window.axios.post('/api/v1/auth/forgot-password', { email: this.email });
            this.success = res.data.message;
            this.email = '';
        } catch (e) {
            this.error = e.response?.data?.message || 'Unable to process request. Please try again.';
        } finally {
            this.loading = false;
        }
    }
}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-brand-900">Vision<span class="text-brand-500">Craft</span></a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Forgot your password?</h1>
            <p class="mt-1 text-sm text-slate-500">Enter your email address and we’ll send you a reset link.</p>
        </div>

        <form @submit.prevent="submit()" class="space-y-4">
            <div>
                <label for="forgot-email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                <input id="forgot-email" x-model="email" type="email" required autocomplete="email" placeholder="you@example.com" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div x-show="success" x-text="success" class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-sm text-emerald-800"></div>
            <div x-show="error" x-text="error" class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-sm text-rose-700"></div>

            <button type="submit" :disabled="loading" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700 disabled:opacity-60 transition">
                <span x-show="!loading">Send Reset Link</span>
                <span x-show="loading">Sending...</span>
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-sm text-slate-600">
            <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:underline">&larr; Back to sign in</a>
            <a href="{{ route('register') }}" class="font-medium text-slate-600 hover:text-brand-600">Create account</a>
        </div>
    </div>
</div>
@endsection
