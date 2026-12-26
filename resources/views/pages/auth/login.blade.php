@extends('layouts.app')
@section('title', 'Sign In — VisionCraft Eyewear')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{
    form: { email: '', password: '', remember: false },
    loading: false,
    error: '',
    showPassword: false,
    async login() {
        this.error = '';
        this.loading = true;
        try {
            const res = await window.axios.post('/api/v1/auth/login', this.form);
            localStorage.setItem('vc_token', res.data.data.token);
            window.location.href = '{{ route('account.index') }}';
        } catch (e) {
            this.error = e.response?.data?.errors?.email?.[0] || e.response?.data?.message || 'Invalid email or password.';
        } finally {
            this.loading = false;
        }
    }
}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-brand-900">Vision<span class="text-brand-500">Craft</span></a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Welcome back</h1>
            <p class="mt-1 text-sm text-slate-500">Sign in to manage orders, wishlist, and prescriptions.</p>
        </div>

        <form @submit.prevent="login()" class="space-y-4">
            <div>
                <label for="login-email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                <input id="login-email" x-model="form.email" type="email" required autocomplete="email" placeholder="you@example.com" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="login-password" class="block text-sm font-medium text-slate-700">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-brand-600 hover:underline">Forgot password?</a>
                </div>
                <div class="relative">
                    <input id="login-password" x-model="form.password" :type="showPassword ? 'text' : 'password'" required autocomplete="current-password" placeholder="Enter your password" class="w-full rounded-xl border-slate-300 text-sm pr-16 focus:border-brand-500 focus:ring-brand-500">
                    <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-3 text-xs font-medium text-slate-500 hover:text-slate-700" x-text="showPassword ? 'Hide' : 'Show'"></button>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input type="checkbox" x-model="form.remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                Keep me signed in
            </label>

            <div x-show="error" x-text="error" class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-sm text-rose-700"></div>

            <button type="submit" :disabled="loading" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700 disabled:opacity-60 transition">
                <span x-show="!loading">Sign In</span>
                <span x-show="loading">Signing in...</span>
            </button>
        </form>

        <p class="mt-6 text-sm text-slate-600 text-center">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Create new account</a>
        </p>
    </div>
</div>
@endsection
