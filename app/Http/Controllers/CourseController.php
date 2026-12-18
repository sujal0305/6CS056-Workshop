<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Admin sees all courses, regular users see only their own
        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', [
            'courses' => $courses,
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        // Create via the relationship so user_id is automatically set
        $course = $request->user()->courses()->create($request->validated());
        
        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validated());
        
        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();
        
        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    public function search(Request $request)
    {
        $user = $request->user();

        // 1. Extract the search parameter (empty string if missing)
        $search = trim((string) $request->query('search', ''));

        // 2. Build the course query
        // 3. Admin searches all courses, normal users only their own
        $query = $user->role === 'admin'
            ? Course::query()
            : $user->courses();

        // 4. Match courses whose name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        // 5. Return the matching courses as JSON
        return response()->json($query->latest()->get());
    }
}