<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    // ➕ PUBLIC SUBMIT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Message sent successfully'
        ]);
    }

    // 📋 ADMIN LIST
    public function index()
    {
        $contacts = Contact::latest()->get();

        return response()->json([
            'status' => true,
            'data' => $contacts
        ]);
    }

    // ❌ DELETE (optional)
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return response()->json([
            'status' => true,
            'message' => 'Message deleted'
        ]);
    }
}
