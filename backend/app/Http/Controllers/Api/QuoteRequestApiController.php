<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\QuoteRequestReceived;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class QuoteRequestApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'division' => 'required|in:trading,logistics,creative,general',
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $validated['status'] = 'new';

        $quoteRequest = QuoteRequest::create($validated);

        $adminEmail = config('mail.admin_to', env('ADMIN_NOTIFICATION_EMAIL', 'mangrovesglobal@gmail.com'));
        Mail::to($adminEmail)->send(new QuoteRequestReceived($quoteRequest));

        return response()->json([
            'success' => true,
            'message' => 'Quote request received.',
            'id' => $quoteRequest->id,
        ], 201);
    }
}
