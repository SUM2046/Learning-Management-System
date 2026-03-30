<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Degree;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    public function index(Request $request)
    {
        $query = Batch::with('degree');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('batch_id', 'like', "%{$search}%")
                  ->orWhereHas('degree', function($degreeQuery) use ($search) {
                      $degreeQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by degree
        if ($request->filled('degree_filter')) {
            $query->where('degree_id', $request->degree_filter);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $batches = $query->paginate($perPage)->withQueryString();

        $degrees = Degree::all();
        return view('admin.batches.index', compact('batches', 'degrees'));
    }

    public function create()
    {
        $degrees = Degree::all();
        return view('admin.batches.create', compact('degrees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|string|max:255|unique:batches',
            'degree_id' => 'nullable|exists:degrees,id',
        ]);

        Batch::create($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Batch created successfully.');
    }

    public function show(Batch $batch)
    {
        $batch->load(['degree', 'courses', 'timetables']);
        return view('admin.batches.show', compact('batch'));
    }

    public function edit(Batch $batch)
    {
        $degrees = Degree::all();
        return view('admin.batches.edit', compact('batch', 'degrees'));
    }

    public function update(Request $request, Batch $batch)
    {
        $request->validate([
            'batch_id' => 'required|string|max:255|unique:batches,batch_id,' . $batch->id,
            'degree_id' => 'nullable|exists:degrees,id',
        ]);

        $batch->update($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Batch updated successfully.');
    }

    public function destroy(Batch $batch)
    {
        // Check if batch has associated students
        if ($batch->studentEnrollments()->count() > 0) {
            return redirect()->route('admin.batches.index')->with('error', 'Cannot delete batch. It has associated student enrollments.');
        }

        // Check if batch has timetables
        if ($batch->timetables()->count() > 0) {
            return redirect()->route('admin.batches.index')->with('error', 'Cannot delete batch. It has associated timetables.');
        }

        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Batch deleted successfully.');
    }

    /**
     * Get batches by degree for AJAX requests
     */
    public function getByDegree(Degree $degree)
    {
        $batches = Batch::where('degree_id', $degree->id)
            ->select('id', 'batch_id as name')
            ->get();
        
        return response()->json($batches);
    }
}
