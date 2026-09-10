<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Models\Resume;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        return response()->json(
            $resume->experiences()->latest()->get()
        );
    }

    public function store(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'required|boolean',
        ]);

        $experience = $resume->experiences()->create($validated);

        return response()->json([
            'message' => 'Experience created successfully',
            'experience' => $experience,
        ], 201);
    }

    public function update(
        Request $request,
        Resume $resume,
        Experience $experience
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($experience->resume_id !== $resume->id) {
            abort(404);
        }

        $validated = $request->validate([
            'company' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'required|boolean',
        ]);

        $experience->update($validated);

        return response()->json([
            'message' => 'Experience updated successfully',
            'experience' => $experience,
        ]);
    }

    public function destroy(
        Request $request,
        Resume $resume,
        Experience $experience
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($experience->resume_id !== $resume->id) {
            abort(404);
        }

        $experience->delete();

        return response()->json([
            'message' => 'Experience deleted successfully',
        ]);
    }
}
