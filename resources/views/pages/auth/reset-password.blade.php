@extends('layouts.app')
@section('title', 'Reset Password — VisionCraft Eyewear')

@section('content')
<div class="max-w-md mx-auto px-4 py-14" x-data="{
    form: {
        token: @js($token),
        email: @js($email),
        password: '',
        password_confirmation: ''
    },
    loading: false,
    success: '',
    error: '',
    async submit() {
        this.error = '';
        this.success = '';
        this.loading = true;
        try {
            const res = await window.axios.post('/api/v1/auth/reset-password', this.form);
            this.success = res.data.message;
            setTimeout(() => window.location.href = '{{ route('login') }}', 1500);
        } catch (e) {
            this.error = e.response?.data?.message || 'Reset failed. Please request a new link.';
        } finally {
            this.loading = false;
        }
    }
}">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Set a new password</h1>
            <p class="mt-1 text-sm text-slate-500">Choose a strong password (minimum 8 characters).</p>
        </div>

        <form @submit.prevent="submit()" class="space-y-4">
            <div>
                <label for="reset-email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                <input id="reset-email" x-model="form.email" type="email" required class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>
            <div>
                <label for="reset-password" class="block text-sm font-medium text-slate-700 mb-1">New password</label>
                <input id="reset-password" x-model="form.password" type="password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>
            <div>
                <label for="reset-confirm" class="block text-sm font-medium text-slate-700 mb-1">Confirm new password</label>
                <input id="reset-confirm" x-model="form.password_confirmation" type="password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div x-show="success" x-text="success" class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-sm text-emerald-800"></div>
            <div x-show="error" x-text="error" class="rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-sm text-rose-700"></div>

            <button type="submit" :disabled="loading" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700 disabled:opacity-60 transition">
                <span x-show="!loading">Update Password</span>
                <span x-show="loading">Updating...</span>
            </button>
        </form>
    </div>
</div>
@endsection
