<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $message = ContactMessage::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for contacting us! We will reply within 24 hours.',
            'data' => ['id' => $message->id],
        ], 201);
    }
}
