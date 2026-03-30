<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Display teacher settings
     */
    public function index()
    {
        $teacher = Auth::user()->teacher;
        
        return view('teacher.settings.index', compact('teacher'));
    }

    /**
     * Update teacher settings
     */
    public function update(Request $request)
    {
        $teacher = Auth::user()->teacher;
        
        $request->validate([
            'department' => 'nullable|string|max:255',
            'specialization' => 'nullable|string|max:255',
            'bio' => 'nullable|string|max:1000',
        ]);

        $teacher->update($request->only(['department', 'specialization']));
        
        // Update user bio if provided
        if ($request->has('bio')) {
            $teacher->user->update(['bio' => $request->bio]);
        }

        return redirect()->back()
            ->with('success', 'Settings updated successfully!');
    }
}

