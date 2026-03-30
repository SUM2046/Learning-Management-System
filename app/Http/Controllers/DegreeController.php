<?php

namespace App\Http\Controllers;

use App\Models\Degree;
use Illuminate\Http\Request;

class DegreeController extends Controller
{
    public function index(Request $request)
    {
        $query = Degree::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('duration_years', 'like', "%{$search}%");
            });
        }

        // Filter by duration
        if ($request->filled('duration_filter')) {
            $query->where('duration_years', $request->duration_filter);
        }

        // Filter by price range
        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $degrees = $query->paginate($perPage)->withQueryString();

        return view('admin.degrees.index', compact('degrees'));
    }

    public function create()
    {
        return view('admin.degrees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration_years' => 'required|integer|min:1|max:8',
            'price' => 'required|numeric|min:0',
        ]);

        Degree::create($request->all());

        return redirect()->route('admin.degrees.index')->with('success', 'Degree created successfully.');
    }

    public function edit(Degree $degree)
    {
        return view('admin.degrees.edit', compact('degree'));
    }

    public function update(Request $request, Degree $degree)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration_years' => 'required|integer|min:1|max:8',
            'price' => 'required|numeric|min:0',
        ]);

        $degree->update($request->all());

        return redirect()->route('admin.degrees.index')->with('success', 'Degree updated successfully.');
    }

    public function destroy(Degree $degree)
    {
        // Check if degree has associated semesters or batches
        if ($degree->semesters()->count() > 0 || $degree->batches()->count() > 0) {
            return redirect()->route('admin.degrees.index')->with('error', 'Cannot delete degree. It has associated semesters or batches.');
        }

        $degree->delete();

        return redirect()->route('admin.degrees.index')->with('success', 'Degree deleted successfully.');
    }
}
