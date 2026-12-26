<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $request->user()->prescriptions()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'left_eye_os' => ['nullable', 'array'],
            'right_eye_od' => ['nullable', 'array'],
            'pd' => ['nullable', 'numeric', 'between:40,80'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $filePath = $request->hasFile('file')
            ? $request->file('file')->store('prescriptions/' . $request->user()->id, env('PRESCRIPTION_DISK', 'local'))
            : null;

        $prescription = $request->user()->prescriptions()->create([
            'label' => $data['label'],
            'left_eye_os' => $data['left_eye_os'] ?? null,
            'right_eye_od' => $data['right_eye_od'] ?? null,
            'pd' => $data['pd'] ?? null,
            'file_path' => $filePath,
            'verification_status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Prescription saved.',
            'data' => $prescription,
        ], 201);
    }

    public function destroy(Request $request, int $id)
    {
        $request->user()->prescriptions()->findOrFail($id)->delete();
        return response()->json(['success' => true, 'message' => 'Prescription deleted.']);
    }
}
