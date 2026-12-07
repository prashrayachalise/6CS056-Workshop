<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Return student page without loading students
    public function index()
    {
        return view('student.list');
    }

    // Student Search and Pagination - Workshop 5
    public function data(Request $request): JsonResponse
    {
        // Validate request parameters
        $validated = $request->validate([
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);

        // Get search term
        $search = trim($validated['search'] ?? '');

        // Get requested page
        $page = (int) ($validated['page'] ?? 1);

        // Number of students per page
        $pageSize = 10;

        // Create student query
        $query = Student::query();

        // Apply search conditions
        if ($search !== '') {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }

        // Count matching students
        $totalStudents = $query->count();

        // Calculate the last page
        $lastPage = max(
            1,
            (int) ceil($totalStudents / $pageSize)
        );

        // Prevent invalid page numbers
        $page = min($page, $lastPage);

        // Calculate records to skip
        $skip = ($page - 1) * $pageSize;

        // Retrieve students using pagination
        $students = $query
            ->orderBy('id', 'desc')
            ->skip($skip)
            ->take($pageSize)
            ->get(['id', 'name', 'email', 'phone']);

        // Return JSON response
        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
            'total' => $totalStudents,
            'per_page' => $pageSize,
        ]);
    }

    // Show create student form
    public function create()
    {
        return view('student.create');
    }

    // Store student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Show student details
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    // Show edit student form
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    // Update student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Student validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
