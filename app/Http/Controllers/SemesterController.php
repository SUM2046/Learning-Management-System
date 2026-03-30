<?php

namespace App\Http\Controllers;

use App\Models\Degree;
use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $query = Semester::with('degree');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('semester_number', 'like', "%{$search}%")
                  ->orWhereHas('degree', function($degreeQuery) use ($search) {
                      $degreeQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by degree
        if ($request->filled('degree_filter')) {
            $query->where('degree_id', $request->degree_filter);
        }

        // Filter by semester number
        if ($request->filled('semester_number_filter')) {
            $query->where('semester_number', $request->semester_number_filter);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $semesters = $query->paginate($perPage)->withQueryString();

        $degrees = Degree::all();
        return view('admin.semesters.index', compact('semesters', 'degrees'));
    }

    public function create()
    {
        $degrees = Degree::all();
        return view('admin.semesters.create', compact('degrees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'semester_number' => 'required|integer|min:1|max:8',
            'degree_id' => 'required|exists:degrees,id',
        ]);

        Semester::create($request->all());

        return redirect()->route('admin.semesters.index')->with('success', 'Semester created successfully.');
    }

    public function edit(Semester $semester)
    {
        $degrees = Degree::all();
        return view('admin.semesters.edit', compact('semester', 'degrees'));
    }

    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'semester_number' => 'required|integer|min:1|max:8',
            'degree_id' => 'required|exists:degrees,id',
        ]);

        $semester->update($request->all());

        return redirect()->route('admin.semesters.index')->with('success', 'Semester updated successfully.');
    }

    public function destroy(Semester $semester)
    {
        // Check if semester has associated course assignments
        if ($semester->courseDegreeSemesters()->count() > 0) {
            return redirect()->route('admin.semesters.index')->with('error', 'Cannot delete semester. It has associated course assignments.');
        }

        $semester->delete();

        return redirect()->route('admin.semesters.index')->with('success', 'Semester deleted successfully.');
    }

    /**
     * Get semesters by degree for AJAX requests
     */
    public function getByDegree(Degree $degree)
    {
        $semesters = Semester::where('degree_id', $degree->id)
            ->select('id', 'name', 'semester_number')
            ->orderBy('semester_number')
            ->get()
            ->map(function ($s) {
                // Derive year from semester number (1,2 => 1; 3,4 => 2; etc.)
                $s->year = (int) ceil(($s->semester_number ?? 1) / 2);
                return $s;
            });
        
        return response()->json($semesters);
    }
}
