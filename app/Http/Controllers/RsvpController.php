<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rsvp;

class RsvpController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:rsvps',
            'attending' => 'required|in:yes,no',
            'guests' => 'required|integer|min:1|max:10',
            'message' => 'nullable|string',
        ]);

        $validatedData['ip_address'] = $request->ip();

        Rsvp::create($validatedData);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you, ' . $validatedData['name'] . '! Your RSVP has been recorded.'
            ]);
        }

        return back()->with('success', 'Thank you, ' . $validatedData['name'] . '! Your RSVP has been recorded.');
    }
}
