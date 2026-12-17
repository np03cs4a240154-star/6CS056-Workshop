<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    // Display courses based on user role
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $courses = Course::all();
        } else {
            $courses = $user->courses()->get();
        }

        return view('course.list', ['courses' => $courses]);
    }

    // Show create course form
    public function create()
    {
        return view('course.create');
    }

    // Save a new course
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        // Automatically associate the course with the logged-in user
        $course = $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display one course
    public function show(string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    // Show edit course form
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    // Update course
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
    // Search courses
public function search(Request $request)
{
    $search = $request->input('search', '');

    $user = auth()->user();

    if ($user->role === 'admin') {
        $query = Course::query();
    } else {
        $query = $user->courses();
    }

    $courses = $query
        ->where('name', 'LIKE', '%' . $search . '%')
        ->get();

    return response()->json($courses);
}
}
