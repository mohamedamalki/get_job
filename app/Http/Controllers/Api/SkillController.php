<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        return response()->json(
            $resume->skills()->latest()->get()
        );
    }

    public function store(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $skill = $resume->skills()->create($validated);

        return response()->json([
            'message' => 'Skill created successfully',
            'skill' => $skill,
        ], 201);
    }

    public function update(
        Request $request,
        Resume $resume,
        Skill $skill
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($skill->resume_id !== $resume->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $skill->update($validated);

        return response()->json([
            'message' => 'Skill updated successfully',
            'skill' => $skill,
        ]);
    }

    public function destroy(
        Request $request,
        Resume $resume,
        Skill $skill
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($skill->resume_id !== $resume->id) {
            abort(404);
        }

        $skill->delete();

        return response()->json([
            'message' => 'Skill deleted successfully',
        ]);
    }
}
