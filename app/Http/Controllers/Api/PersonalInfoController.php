<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PersonalInfoController extends Controller
{
    public function show(Request $request)
    {
        $personalInfo = $request->user()->personalInfo;

        if (!$personalInfo) {
            abort(404, 'Personal information not found');
        }

        return response()->json($personalInfo);
    }

    public function store(Request $request)
    {
        if ($request->user()->personalInfo()->exists()) {
            return response()->json([
                'message' => 'Personal information already exists'
            ], 409);
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'linkedin_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
        ]);

        $personalInfo = $request->user()
            ->personalInfo()
            ->create($validated);

        return response()->json([
            'message' => 'Personal information created successfully',
            'personal_info' => $personalInfo,
        ], 201);
    }

    public function update(Request $request)
    {
        $personalInfo = $request->user()->personalInfo;

        if (!$personalInfo) {
            abort(404, 'Personal information not found');
        }

        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'linkedin_url' => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
        ]);

        $personalInfo->update($validated);

        return response()->json([
            'message' => 'Personal information updated successfully',
            'personal_info' => $personalInfo,
        ]);
    }

    public function destroy(Request $request)
    {
        $personalInfo = $request->user()->personalInfo;

        if (!$personalInfo) {
            abort(404, 'Personal information not found');
        }

        $personalInfo->delete();

        return response()->json([
            'message' => 'Personal information deleted successfully',
        ]);
    }
}
