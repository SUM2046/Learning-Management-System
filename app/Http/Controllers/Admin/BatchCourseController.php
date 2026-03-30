<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BatchCourseController extends Controller
{
    /**
     * Display courses assigned to a batch
     */
    public function index(Batch $batch, Request $request)
    {
        $courses = $batch->courses()
            ->with(['teacher.user'])
            ->withPivot('course_type', 'is_active', 'notes', 'created_at')
            ->orderBy('pivot_course_type')
            ->orderBy('title')
            ->get();

        // If this is an AJAX request, return JSON
        if ($request->ajax()) {
            return response()->json([
                'courses' => $courses->map(function ($course) {
                    return [
                        'id' => $course->id,
                        'title' => $course->title,
                        'description' => $course->description,
                        'price' => $course->price,
                        'teacher' => $course->teacher ? [
                            'id' => $course->teacher->id,
                            'user' => $course->teacher->user ? [
                                'name' => $course->teacher->user->name,
                            ] : null,
                        ] : null,
                        'course_type' => $course->pivot->course_type,
                        'is_active' => $course->pivot->is_active,
                    ];
                })
            ]);
        }

        $courseTypeSummary = $batch->getCourseTypeSummary();

        return view('admin.batches.courses.index', compact('batch', 'courses', 'courseTypeSummary'));
    }

    /**
     * Show the form for assigning courses to a batch
     */
    public function create(Batch $batch)
    {
        // Get all published courses
        $allCourses = Course::where('status', 'published')
            ->orderBy('title')
            ->get();

        // Get courses already assigned to this batch
        $assignedCourseIds = $batch->courses()->pluck('course_id')->toArray();

        // Separate courses by type
        if ($batch->hasDegree()) {
            // Get courses assigned to this degree through course_degree_semester table
            $degreeCourses = $allCourses->filter(function($course) use ($batch) {
                return $course->isAssignedToDegree($batch->degree_id);
            })->whereNotIn('id', $assignedCourseIds);
            
            // Get other degree courses (assigned to other degrees)
            $otherDegreeCourses = $allCourses->filter(function($course) use ($batch) {
                return !$course->isStandalone() && !$course->isAssignedToDegree($batch->degree_id);
            })->whereNotIn('id', $assignedCourseIds);
        } else {
            $degreeCourses = collect([]);
            // Get all degree courses for standalone-only batches
            $otherDegreeCourses = $allCourses->filter(function($course) {
                return !$course->isStandalone();
            })->whereNotIn('id', $assignedCourseIds);
        }
        
        // Get standalone courses (not assigned to any degree)
        $standaloneCourses = $allCourses->filter(function($course) {
            return $course->isStandalone();
        })->whereNotIn('id', $assignedCourseIds);

        return view('admin.batches.courses.create', compact('batch', 'degreeCourses', 'standaloneCourses', 'otherDegreeCourses'));
    }

    /**
     * Store assigned courses for a batch
     */
    public function store(Request $request, Batch $batch)
    {
        // Debug: Log the incoming request data
        \Log::info('Course assignment request:', $request->all());
        
        // Filter out courses that don't have course_id (unchecked courses)
        $validCourses = collect($request->courses)->filter(function($courseData) {
            return isset($courseData['course_id']) && !empty($courseData['course_id']);
        });
        
        \Log::info('Valid courses after filtering:', $validCourses->toArray());
        
        if ($validCourses->isEmpty()) {
            \Log::warning('No valid courses found in request');
            return redirect()->back()
                ->with('error', 'Please select at least one course to assign.')
                ->withInput();
        }
        
        try {
            $request->validate([
                'courses' => 'required|array|min:1',
                'courses.*.course_id' => 'required|exists:courses,id',
                'courses.*.course_type' => 'required|in:degree,standalone',
                'courses.*.is_active' => 'boolean',
                'courses.*.notes' => 'nullable|string|max:500',
            ]);
            
            \Log::info('Validation passed, processing courses');
            
            DB::transaction(function () use ($validCourses, $batch) {
                foreach ($validCourses as $courseData) {
                    $course = Course::find($courseData['course_id']);
                    if ($course) {
                        \Log::info("Assigning course {$course->id} ({$course->title}) to batch {$batch->id}");
                        $batch->assignCourse(
                            $course,
                            $courseData['course_type'],
                            $courseData['is_active'] ?? true,
                            $courseData['notes'] ?? null
                        );
                    }
                }
            });

            \Log::info('Course assignment completed successfully');
            return redirect()->route('admin.batches.courses.index', $batch)
                ->with('success', 'Courses assigned to batch successfully.');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Course assignment error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to assign courses: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Assign all degree courses to a batch
     */
    public function assignAllDegreeCourses(Batch $batch)
    {
        if (!$batch->hasDegree()) {
            return redirect()->route('admin.batches.courses.index', $batch)
                ->with('error', 'Cannot assign degree courses to a batch without a degree.');
        }

        $batch->assignAllDegreeCourses();

        return redirect()->route('admin.batches.courses.index', $batch)
            ->with('success', 'All degree courses assigned to batch successfully.');
    }

    /**
     * Update a course assignment
     */
    public function update(Request $request, Batch $batch, Course $course)
    {
        $request->validate([
            'course_type' => 'required|in:degree,standalone',
            'is_active' => 'boolean',
            'notes' => 'nullable|string|max:500',
        ]);

        $batch->courses()->updateExistingPivot($course->id, [
            'course_type' => $request->course_type,
            'is_active' => $request->is_active ?? true,
            'notes' => $request->notes,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.batches.courses.index', $batch)
            ->with('success', 'Course assignment updated successfully.');
    }

    /**
     * Remove a course from a batch
     */
    public function destroy(Batch $batch, Course $course)
    {
        $batch->removeCourse($course);

        return redirect()->route('admin.batches.courses.index', $batch)
            ->with('success', 'Course removed from batch successfully.');
    }

    /**
     * Bulk remove courses from a batch
     */
    public function bulkDestroy(Request $request, Batch $batch)
    {
        $request->validate([
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'exists:courses,id',
        ]);

        DB::transaction(function () use ($request, $batch) {
            foreach ($request->course_ids as $courseId) {
                $batch->removeCourse(Course::find($courseId));
            }
        });

        return redirect()->route('admin.batches.courses.index', $batch)
            ->with('success', 'Selected courses removed from batch successfully.');
    }

    /**
     * Toggle course active status
     */
    public function toggleActive(Batch $batch, Course $course)
    {
        $currentStatus = $batch->courses()->where('course_id', $course->id)->first()->pivot->is_active;
        
        $batch->courses()->updateExistingPivot($course->id, [
            'is_active' => !$currentStatus,
            'updated_at' => now(),
        ]);

        $status = !$currentStatus ? 'activated' : 'deactivated';
        
        return redirect()->route('admin.batches.courses.index', $batch)
            ->with('success', "Course {$status} successfully.");
    }
}