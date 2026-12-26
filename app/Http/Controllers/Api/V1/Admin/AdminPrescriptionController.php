<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\Request;

class AdminPrescriptionController extends Controller
{
    public function verify(Request $request, int $id)
    {
        $data = $request->validate([
            'verification_status' => ['required', 'in:verified,rejected'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $prescription = Prescription::findOrFail($id);
        $prescription->update($data);

        return response()->json(['success' => true, 'message' => 'Prescription updated.', 'data' => $prescription]);
    }
}
