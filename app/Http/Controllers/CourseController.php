<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Display all courses
    public function index()
    {
        $courses = Course::all();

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

        $validated['is_active'] = $request->has('is_active');

        $course = Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    // Display one course
    public function show(string $id)
    {
        $course = Course::findOrFail($id);

        return view('course.detail', ['course' => $course]);
    }

    // Show edit course form
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);

        return view('course.edit', ['course' => $course]);
    }

    // Update course
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => 'required|in:Easy,Medium,Hard',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $course->update($validated);

        return redirect('/courses/' . $course->id)
            ->with('success', 'Course updated successfully!');
    }

    // Delete course
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        $course->delete();

        return redirect('/courses')
            ->with('success', 'Course deleted successfully!');
    }
}
