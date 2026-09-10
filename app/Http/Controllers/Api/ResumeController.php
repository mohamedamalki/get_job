<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function index(Request $request) {
        $resumes = $request->user()->resumes()->latest()->get();
        return response()->json($resumes);
    }
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255'
        ]);
        $resume = $request->user()->resumes()->create($validated);
        return response()->json([
            'message' => 'resume created successfully',
            'resume' => $resume
        ], 201);
    }
    public function show(Request $request, Resume $resume) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'unauthorized');
        }
        return response()->json($resume);
    }
    public function update(Request $request, Resume $resume) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'unauthorized');
        }
        $validated = $request->validate([
            'title' => 'required|string|max:255'
        ]);
        $resume->update($validated);
        return response()->json([
            'message' => 'resume updated successfully',
            'resume' => $resume
        ]);
    }
    public function destroy(Request $request, Resume $resume) {
        if ($resume->user_id !== $request->user()->id) {
            abort(403, 'unauthorized');
        }
        $resume->delete();
        return response()->json([
            'message' => 'resume deleted successfully'
        ]);
    }
}
