<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Resume;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(Request $request, Resume $resume) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
        return response()->json($resume->educations()->latest()->get());
    }
    public function store(Request $request, Resume $resume) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
        $validate = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date'
        ]);
        $education = $resume->educations()->create($validate);
        return response()->json([
            'message' => 'education created successfully',
            'education' => $education
        ],201);
    }
    public function update(Request $request, Resume $resume, Education $education) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
        if ($education->resume_id !== $resume->id ) {
            abort(404);
        }
        $validate = $request->validate([
            'institution' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date'
        ]);
        $education->update($validate);
        return response()->json([
            'message' => 'education updated successfully',
            'education' => $education
        ]);
    }

    public function destroy(Request $request, Resume $resume, Education $education) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'Unauthorized');
        }
        if ($education->resume_id !== $resume->id) {
            abort(404);
        }
        $education->delete();
        return response()->json([
            'message' => 'education deleted successfully'
        ]);
    }
}
