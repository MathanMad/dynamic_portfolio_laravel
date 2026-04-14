<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
     // 📋 LIST
    public function index()
    {
        $projects = Project::with(['skills', 'images', 'company'])
            ->orderBy('order', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $projects
        ]);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|uuid|exists:experiences,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'github_link' => 'nullable|url',
            'live_link' => 'nullable|url',
            'skills' => 'nullable|array',
            'skills.*' => 'uuid|exists:skills,id',
            'images' => 'nullable|array',
            'images.*' => 'file|mimes:png,jpg,jpeg,webp|max:4096'
        ]);

        DB::beginTransaction();

        try {

            // 🔥 create project
            $project = Project::create([
                'company_id' => $request->company_id,
                'title' => $request->title,
                'description' => $request->description,
                'github_link' => $request->github_link,
                'live_link' => $request->live_link,
                'is_featured' => $request->is_featured ?? false,
                'order' => $request->order ?? 0
            ]);

            // 🔥 attach skills
            if ($request->skills) {
                $project->skills()->attach($request->skills);
            }

            // 🔥 upload images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {

                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs('projects', $filename, 'public');

                    ProjectImage::create([
                        'project_id' => $project->id,
                        'image' => $path,
                        'order' => $index,
                        'is_active' => true
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Project created successfully',
                'data' => $project->load(['skills', 'images'])
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'company_id' => 'required|uuid|exists:experiences,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'github_link' => 'nullable|url',
            'live_link' => 'nullable|url',
            'skills' => 'nullable|array',
            'skills.*' => 'uuid|exists:skills,id',
            'images' => 'nullable|array',
            'images.*' => 'file|mimes:png,jpg,jpeg,webp|max:4096'
        ]);

        DB::beginTransaction();

        try {

            $project->update([
                'company_id' => $request->company_id,
                'title' => $request->title,
                'description' => $request->description,
                'github_link' => $request->github_link,
                'live_link' => $request->live_link,
                'is_featured' => $request->is_featured ?? $project->is_featured,
                'order' => $request->order ?? $project->order
            ]);

            // 🔥 sync skills
            if ($request->skills) {
                $project->skills()->sync($request->skills);
            }

            // 🔥 replace images
            if ($request->hasFile('images')) {

                // delete old images 🔥
                $oldImages = ProjectImage::where('project_id', $project->id)->get();

                foreach ($oldImages as $img) {
                    if ($img->image && Storage::disk('public')->exists($img->image)) {
                        Storage::disk('public')->delete($img->image);
                    }
                }

                ProjectImage::where('project_id', $project->id)->delete();

                // upload new images
                foreach ($request->file('images') as $index => $file) {

                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

                    $path = $file->storeAs('projects', $filename, 'public');

                    ProjectImage::create([
                        'project_id' => $project->id,
                        'image' => $path,
                        'order' => $index,
                        'is_active' => true
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Project updated successfully',
                'data' => $project->load(['skills', 'images'])
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ❌ DELETE
    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        // 🔥 delete images
        $images = ProjectImage::where('project_id', $project->id)->get();

        foreach ($images as $img) {
            if ($img->image && Storage::disk('public')->exists($img->image)) {
                Storage::disk('public')->delete($img->image);
            }
        }

        ProjectImage::where('project_id', $project->id)->delete();

        $project->delete();

        return response()->json([
            'status' => true,
            'message' => 'Project deleted successfully'
        ]);
    }
}
