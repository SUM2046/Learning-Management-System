<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Degree;
use App\Models\Teacher;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('teacher.user', 'courseDegreeSemesters.degree', 'courseDegreeSemesters.semester');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('teacher.user', function($teacherQuery) use ($search) {
                      $teacherQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by course type
        if ($request->filled('course_type_filter')) {
            $query->where('course_type', $request->course_type_filter);
        }

        // Filter by status
        if ($request->filled('status_filter')) {
            $query->where('status', $request->status_filter);
        }

        // Filter by teacher
        if ($request->filled('teacher_filter')) {
            $query->where('teacher_id', $request->teacher_filter);
        }

        // Filter by price range
        if ($request->filled('price_min')) {
            $query->where('individual_price', '>=', $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('individual_price', '<=', $request->price_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $courses = $query->paginate($perPage)->withQueryString();

        $teachers = Teacher::with('user')->get();
        return view('admin.courses.index', compact('courses', 'teachers'));
    }

    public function create()
    {
        $teachers = Teacher::with('user')->get();
        $degrees = Degree::all();
        return view('admin.courses.create', compact('teachers', 'degrees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teacher_id' => 'required|exists:teachers,id',
            'course_type' => 'required|in:degree,standalone',
            'individual_price' => 'nullable|numeric|min:0',
            'credits' => 'nullable|integer|min:1|max:100',
            'gpa_credits' => 'nullable|numeric|min:0|max:4',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Set individual_price to null if course_type is degree
        if ($data['course_type'] === 'degree') {
            $data['individual_price'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit(Course $course)
    {
        $teachers = Teacher::with('user')->get();
        $degrees = Degree::all();
        return view('admin.courses.edit', compact('course', 'teachers', 'degrees'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teacher_id' => 'required|exists:teachers,id',
            'course_type' => 'required|in:degree,standalone',
            'individual_price' => 'nullable|numeric|min:0',
            'credits' => 'nullable|integer|min:1|max:100',
            'gpa_credits' => 'nullable|numeric|min:0|max:4',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Set individual_price to null if course_type is degree
        if ($data['course_type'] === 'degree') {
            $data['individual_price'] = null;
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        // Check if course has associated modules, assignments, or enrollments
        if ($course->modules()->count() > 0 || $course->assignments()->count() > 0 || $course->enrollments()->count() > 0) {
            return redirect()->route('admin.courses.index')->with('error', 'Cannot delete course. It has associated modules, assignments, or enrollments.');
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully.');
    }
}
