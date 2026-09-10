<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Resume;
use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function index(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        return response()->json(
            $resume->languages()->latest()->get()
        );
    }

    public function store(Request $request, Resume $resume)
    {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'level' => 'nullable|string|max:100',
        ]);

        $language = $resume->languages()->create($validated);

        return response()->json([
            'message' => 'Language created successfully',
            'language' => $language,
        ], 201);
    }

    public function update(
        Request $request,
        Resume $resume,
        Language $language
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($language->resume_id !== $resume->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'level' => 'nullable|string|max:100',
        ]);

        $language->update($validated);

        return response()->json([
            'message' => 'Language updated successfully',
            'language' => $language,
        ]);
    }

    public function destroy(
        Request $request,
        Resume $resume,
        Language $language
    ) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }

        if ($language->resume_id !== $resume->id) {
            abort(404);
        }

        $language->delete();

        return response()->json([
            'message' => 'Language deleted successfully',
        ]);
    }
}
