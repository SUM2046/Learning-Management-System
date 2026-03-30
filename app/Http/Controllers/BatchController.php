<?php

namespace App\Http\Controllers;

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
            'degree_id' => 'required|exists:degrees,id',
        ]);

        Batch::create($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Batch created successfully.');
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
            'degree_id' => 'required|exists:degrees,id',
        ]);

        $batch->update($request->all());

        return redirect()->route('admin.batches.index')->with('success', 'Batch updated successfully.');
    }

    public function destroy(Batch $batch)
    {
        // Check if batch has associated students
        if ($batch->students()->count() > 0) {
            return redirect()->route('admin.batches.index')->with('error', 'Cannot delete batch. It has associated students.');
        }

        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Batch deleted successfully.');
    }
}
