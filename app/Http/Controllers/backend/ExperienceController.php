<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Experience;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ExperienceController extends Controller
{
   // 📋 LIST
    public function index()
    {
        $experiences = Experience::orderBy('start_date', 'desc')->get();

        $experiences->map(function ($exp) {

            $start = Carbon::parse($exp->start_date);
            $end = $exp->is_current
                ? now()
                : ($exp->end_date ? Carbon::parse($exp->end_date) : now());

            $diff = $start->diff($end);

            // 🔥 clean duration format
            $exp->duration = $diff->y . 'Y ' . $diff->m . 'M';

            return $exp;
        });

        return response()->json([
            'status' => true,
            'data' => $experiences
        ]);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string',
            'company_logo' => 'nullable|file|mimes:png,jpg,jpeg,svg|max:2048',
            'company_website' => 'nullable|url',
            'company_location' => 'nullable|string',
            'role' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'is_current' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $logoPath = null;

        // 🔥 upload logo
        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $logoPath = $file->storeAs('companies', $filename, 'public');
        }

        $experience = Experience::create([
            'company_name' => $request->company_name,
            'company_logo' => $logoPath,
            'company_website' => $request->company_website,
            'company_location' => $request->company_location,
            'role' => $request->role,
            'start_date' => $request->start_date,
            'end_date' => $request->is_current ? null : $request->end_date,
            'is_current' => $request->is_current ?? false,
            'description' => $request->description
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Experience created',
            'data' => $experience
        ]);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $exp = Experience::findOrFail($id);

        $request->validate([
            'company_name' => 'required|string',
            'company_logo' => 'nullable|file|mimes:png,jpg,jpeg,svg|max:2048',
            'company_website' => 'nullable|url',
            'company_location' => 'nullable|string',
            'role' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'is_current' => 'boolean',
            'description' => 'nullable|string'
        ]);

        $logoPath = $exp->company_logo;

        // 🔥 new logo upload
        if ($request->hasFile('company_logo')) {

            // old delete
            if ($exp->company_logo && Storage::disk('public')->exists($exp->company_logo)) {
                Storage::disk('public')->delete($exp->company_logo);
            }

            $file = $request->file('company_logo');

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $logoPath = $file->storeAs('companies', $filename, 'public');
        }

        $exp->update([
            'company_name' => $request->company_name,
            'company_logo' => $logoPath,
            'company_website' => $request->company_website,
            'company_location' => $request->company_location,
            'role' => $request->role,
            'start_date' => $request->start_date,
            'end_date' => $request->is_current ? null : $request->end_date,
            'is_current' => $request->is_current ?? $exp->is_current,
            'description' => $request->description
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Experience updated',
            'data' => $exp
        ]);
    }

    // ❌ DELETE
    public function destroy($id)
    {
        $exp = Experience::findOrFail($id);

        // 🔥 delete logo
        if ($exp->company_logo && Storage::disk('public')->exists($exp->company_logo)) {
            Storage::disk('public')->delete($exp->company_logo);
        }

        $exp->delete();

        return response()->json([
            'status' => true,
            'message' => 'Experience deleted'
        ]);
    }
}
