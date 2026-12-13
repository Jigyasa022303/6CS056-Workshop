<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses
    public function index(Request $request)
{
    if ($request->user()->role === 'admin') {
        $query = Course::query();
    } else {
        $query = $request->user()->courses();
    }

    // Search courses by name
    if ($request->has('search') && $request->search !== '') {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
    }

    $courses = $query->latest()->get();

    // Return JSON for Fetch API requests
    if ($request->expectsJson()) {
        return response()->json($courses);
    }

    return view('course.list', compact('courses'));
}
    // Show create form
    public function create()
    {
        return view('course.create');
    }

    // Store a new course
    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        // Automatically assign the logged-in user's ID
        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', 'Course created successfully!');
    }

    // Show course details
    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', compact('course'));
    }

    // Show edit form
    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', compact('course'));
    }

    // Update course
    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validated();

        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
