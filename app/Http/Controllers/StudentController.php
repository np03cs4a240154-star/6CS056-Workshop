<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display students page
public function index()
{
    return view('student.list');
}
// Return student data with search and pagination
public function data(Request $request)
{
    $search = $request->input('search', '');
    $page = max(1, (int) $request->input('page', 1));

    $query = Student::query();

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', '%' . $search . '%')
              ->orWhere('email', 'LIKE', '%' . $search . '%');
        });
    }

    $perPage = 5;

    $totalStudents = $query->count();

    $students = $query
        ->orderBy('id')
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();

    $lastPage = max(1, (int) ceil($totalStudents / $perPage));

    return response()->json([
        'students' => $students,
        'current_page' => $page,
        'last_page' => $lastPage,
    ]);
}

    // Show create student form
    public function create()
    {
        return view('student.create');
    }

    // Save a new student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display one student
    public function show(string $id)
    {
        $student = Student::findOrFail($id);

        return view('student.detail', ['student' => $student]);
    }

    // Show edit student form
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);

        return view('student.edit', ['student' => $student]);
    }

    // Update student
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student->id)
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($validated);

        return redirect('/students/' . $student->id)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect('/students')
            ->with('success', 'Student deleted successfully!');
    }
}
