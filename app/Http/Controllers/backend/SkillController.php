<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class SkillController extends Controller
{
    // 📋 LIST
    public function index()
    {
        $skills = Skill::orderBy('order', 'asc')->get();

        return response()->json([
            'status' => true,
            'data' => $skills
        ]);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:skills,name',
            'icon' => 'nullable|file|mimes:svg,png,jpg,jpeg|max:2048',
            'type' => 'nullable|string',
            'order' => 'nullable|integer'
        ]);

        $path = null;

        // 🔥 icon upload
        if ($request->hasFile('icon')) {
            $file = $request->file('icon');

            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('skills', $filename, 'public'); // skills folder 🔥
        }

        $skill = Skill::create([
            'name' => $request->name,
            'icon' => $path,
            'type' => $request->type,
            'order' => $request->order ?? 0,
            'is_active' => $request->is_active ?? true
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Skill created successfully',
            'data' => $skill
        ]);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:skills,name,' . $id,
            'icon' => 'nullable|file|mimes:svg,png,jpg,jpeg|max:2048',
            'type' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean'
        ]);

        $path = $skill->icon;

        // 🔥 new icon upload
        if ($request->hasFile('icon')) {

            // old file delete 🔥
            if ($skill->icon && Storage::disk('public')->exists($skill->icon)) {
                Storage::disk('public')->delete($skill->icon);
            }

            $file = $request->file('icon');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            $path = $file->storeAs('skills', $filename, 'public');
        }

        $skill->update([
            'name' => $request->name,
            'icon' => $path,
            'type' => $request->type,
            'order' => $request->order ?? $skill->order,
            'is_active' => $request->is_active ?? $skill->is_active
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Skill updated successfully',
            'data' => $skill
        ]);
    }

    // ❌ DELETE
    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);

        // 🔥 delete file
        if ($skill->icon && Storage::disk('public')->exists($skill->icon)) {
            Storage::disk('public')->delete($skill->icon);
        }

        $skill->delete();

        return response()->json([
            'status' => true,
            'message' => 'Skill deleted successfully'
        ]);
    }
}
