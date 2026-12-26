@extends('layouts.app')
@section('title', 'Create New Account — VisionCraft Eyewear')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{
    form: { name: '', email: '', phone: '', password: '', password_confirmation: '' },
    loading: false,
    error: '',
    fieldErrors: {},
    async register() {
        this.error = '';
        this.fieldErrors = {};
        this.loading = true;
        try {
            const res = await window.axios.post('/api/v1/auth/register', this.form);
            localStorage.setItem('vc_token', res.data.data.token);
            window.location.href = '{{ route('account.index') }}';
        } catch (e) {
            this.fieldErrors = e.response?.data?.errors || {};
            this.error = e.response?.data?.message || 'Could not create account. Please check your details.';
        } finally {
            this.loading = false;
        }
    }
}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-brand-900">Vision<span class="text-brand-500">Craft</span></a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Create your account</h1>
            <p class="mt-1 text-sm text-slate-500">Save prescriptions, track orders, and check out faster.</p>
        </div>

        <form @submit.prevent="register()" class="space-y-4">
            <div>
                <label for="reg-name" class="block text-sm font-medium text-slate-700 mb-1">Full name</label>
                <input id="reg-name" x-model="form.name" type="text" required autocomplete="name" placeholder="Aarav Patel" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                <p x-show="fieldErrors.name" x-text="fieldErrors.name?.[0]" class="mt-1 text-xs text-rose-600"></p>
            </div>

            <div>
                <label for="reg-email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                <input id="reg-email" x-model="form.email" type="email" required autocomplete="email" placeholder="you@example.com" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                <p x-show="fieldErrors.email" x-text="fieldErrors.email?.[0]" class="mt-1 text-xs text-rose-600"></p>
            </div>

            <div>
                <label for="reg-phone" class="block text-sm font-medium text-slate-700 mb-1">Phone number <span class="text-slate-400 font-normal">(optional)</span></label>
                <input id="reg-phone" x-model="form.phone" type="tel" autocomplete="tel" placeholder="+91 98765 43210" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div>
                <label for="reg-password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input id="reg-password" x-model="form.password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimum 8 characters" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
                <p x-show="fieldErrors.password" x-text="fieldErrors.password?.[0]" class="mt-1 text-xs text-rose-600"></p>
            </div>

            <div>
                <label for="reg-password-confirm" class="block text-sm font-medium text-slate-700 mb-1">Confirm password</label>
                <input id="reg-password-confirm" x-model="form.password_confirmation" type="password" required minlength="8" autocomplete="new-password" placeholder="Re-enter password" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div x-show="error" x-text="error" class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-sm text-rose-700"></div>

            <button type="submit" :disabled="loading" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700 disabled:opacity-60 transition">
                <span x-show="!loading">Create Account</span>
                <span x-show="loading">Creating account...</span>
            </button>
        </form>

        <p class="mt-6 text-sm text-slate-600 text-center">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Sign in</a>
        </p>
    </div>
</div>
@endsection
