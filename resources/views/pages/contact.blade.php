@extends('layouts.app')
@section('title', 'Contact Us — VisionCraft Eyewear')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 grid grid-cols-1 md:grid-cols-2 gap-10" x-data="{
    form: { name: '', email: '', subject: '', message: '' },
    status: '',
    async submit() {
        this.status = 'Sending...';
        try {
            const res = await window.axios.post('/api/v1/contact', this.form);
            this.status = res.data.message;
            this.form = { name: '', email: '', subject: '', message: '' };
        } catch (e) {
            this.status = e.response?.data?.message || 'Failed to send message.';
        }
    }
}">
    <div>
        <h1 class="text-3xl font-bold text-slate-900">Contact Us</h1>
        <p class="mt-3 text-slate-600">Questions about prescriptions, sizing, or an order? Our optical support team is happy to help.</p>
        <div class="mt-8 space-y-4 text-sm text-slate-700">
            <div><strong>Email:</strong> hello@visioncraft.example</div>
            <div><strong>Phone:</strong> +91 98765 43210</div>
            <div><strong>Flagship Studio:</strong> 24 MG Road, Ahmedabad</div>
            <div><strong>Hours:</strong> Mon–Sat, 10:00 AM – 7:00 PM</div>
        </div>
    </div>

    <form @submit.prevent="submit()" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <input x-model="form.name" required placeholder="Your Name" class="w-full rounded-lg border-slate-300 text-sm">
        <input x-model="form.email" type="email" required placeholder="Email Address" class="w-full rounded-lg border-slate-300 text-sm">
        <input x-model="form.subject" required placeholder="Subject" class="w-full rounded-lg border-slate-300 text-sm">
        <textarea x-model="form.message" required rows="4" placeholder="How can we help?" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">Send Message</button>
        <p x-show="status" x-text="status" class="text-sm font-medium text-brand-700"></p>
    </form>
</div>
@endsection
