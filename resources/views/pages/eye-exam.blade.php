@extends('layouts.app')
@section('title', 'Book an Eye Exam — VisionCraft Eyewear')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14" x-data="{
    form: { name: '', email: '', phone: '', store_location: 'Ahmedabad - MG Road', service_type: 'eye_exam', date: '', time: '11:00', notes: '' },
    slots: ['10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'],
    status: '',
    async loadSlots() {
        if (!this.form.date) return;
        const res = await window.axios.get('/api/v1/appointments/slots', { params: { date: this.form.date, store_location: this.form.store_location } });
        this.slots = res.data.data.slots;
        if (this.slots.length) this.form.time = this.slots[0];
    },
    async book() {
        this.status = 'Booking...';
        try {
            const payload = { ...this.form, scheduled_at: this.form.date + ' ' + this.form.time + ':00' };
            const res = await window.axios.post('/api/v1/appointments', payload);
            this.status = res.data.message;
        } catch (e) {
            this.status = e.response?.data?.message || 'Could not book slot.';
        }
    }
}">
    <h1 class="text-3xl font-bold text-slate-900">Book an Eye Exam or Styling Consultation</h1>
    <p class="mt-2 text-slate-600 mb-6">Schedule a comprehensive checkup with a licensed optometrist.</p>

    <form @submit.prevent="book()" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input x-model="form.name" required placeholder="Full Name" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.email" type="email" required placeholder="Email Address" class="rounded-lg border-slate-300 text-sm">
            <input x-model="form.phone" required placeholder="Phone Number" class="rounded-lg border-slate-300 text-sm">
            <select x-model="form.service_type" class="rounded-lg border-slate-300 text-sm">
                <option value="eye_exam">Comprehensive Eye Exam</option>
                <option value="styling_consult">Frame Styling Consultation</option>
            </select>
            <select x-model="form.store_location" @change="loadSlots()" class="rounded-lg border-slate-300 text-sm">
                <option>Ahmedabad - MG Road</option>
                <option>Mumbai - Bandra West</option>
                <option>Virtual Consultation</option>
            </select>
            <input x-model="form.date" @change="loadSlots()" type="date" required class="rounded-lg border-slate-300 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Available Time Slots</label>
            <div class="flex flex-wrap gap-2">
                <template x-for="slot in slots" :key="slot">
                    <button type="button" @click="form.time = slot"
                        :class="form.time === slot ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700 border-slate-300'"
                        class="px-3 py-1.5 rounded-lg border text-sm" x-text="slot"></button>
                </template>
            </div>
        </div>

        <textarea x-model="form.notes" rows="3" placeholder="Any notes for the optometrist (optional)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">Confirm Appointment</button>
        <p x-show="status" x-text="status" class="text-sm font-medium text-brand-700"></p>
    </form>
</div>
@endsection
