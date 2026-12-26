<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function slots(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
            'store_location' => ['required', 'string', 'max:120'],
        ]);

        $standardSlots = ['10:00', '11:00', '12:00', '14:00', '15:00', '16:00', '17:00'];
        $booked = Appointment::whereDate('scheduled_at', $data['date'])
            ->where('store_location', $data['store_location'])
            ->where('status', 'booked')
            ->pluck('scheduled_at')
            ->map(fn ($dt) => Carbon::parse($dt)->format('H:i'))
            ->toArray();

        $available = array_values(array_diff($standardSlots, $booked));

        return response()->json(['success' => true, 'data' => ['date' => $data['date'], 'slots' => $available]]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'phone' => ['required', 'string', 'max:30'],
            'store_location' => ['required', 'string', 'max:120'],
            'service_type' => ['required', 'in:eye_exam,styling_consult'],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $exists = Appointment::where('store_location', $data['store_location'])
            ->where('scheduled_at', Carbon::parse($data['scheduled_at']))
            ->where('status', 'booked')
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'This time slot is already booked.'], 400);
        }

        $appointment = Appointment::create([
            ...$data,
            'user_id' => $request->user()?->id,
            'status' => 'booked',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Appointment booked successfully.',
            'data' => $appointment,
        ], 201);
    }
}
