<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
{
    $query = Student::query();

    // Search students by name
    if ($request->has('search') && $request->search !== '') {
        $query->where('name', 'LIKE', '%' . $request->search . '%');
    }

    // Paginate students (5 per page)
    $students = $query->latest()->paginate(5);

    // Return JSON for Fetch API
    if ($request->expectsJson()) {
        return response()->json([
            'data' => $students->items(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
            'total' => $students->total()
        ]);
    }

    return view('student.list', compact('students'));
}
// Show create student form
public function create()
{
    return view('student.create');
}

// Store a new student
public function store(StoreStudentRequest $request)
{
    $validated = $request->validated();

    Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', 'Student created successfully!');
}

    public function show(Student $student)
    {
        return view('student.detail', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $validated = $request->validated();

        $student->update($validated);

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
