<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // View all students in table with pagination and search
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Student::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('course', 'like', '%' . $search . '%')
                  ->orWhere('student_id', 'like', '%' . $search . '%');
            });
        }

        // Paginate by 5 students for demonstration (usually 10 or 15)
        $students = $query->orderBy('created_at', 'desc')->paginate(5)->withQueryString();

        return view('students.index', compact('students', 'search'));
    }

    // Add student form
    public function create()
    {
        return view('students.create');
    }

    // Store student details
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|string|unique:students,student_id|max:50',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email|max:255',
            'phone' => 'required|regex:/^[0-9]+$/|max:15',
            'gender' => 'required|in:Male,Female,Other',
            'dob' => 'required|date',
            'course' => 'required|string|max:255',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'phone.regex' => 'The phone number must contain only numbers.',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('student_photos', 'public');
            $data['photo'] = $path;
        }

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }

    // Edit student form
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // Update student details
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $student->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $student->id,
            'phone' => 'required|regex:/^[0-9]+$/|max:15',
            'gender' => 'required|in:Male,Female,Other',
            'dob' => 'required|date',
            'course' => 'required|string|max:255',
            'address' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'phone.regex' => 'The phone number must contain only numbers.',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($student->photo && Storage::disk('public')->exists($student->photo)) {
                Storage::disk('public')->delete($student->photo);
            }

            $path = $request->file('photo')->store('student_photos', 'public');
            $data['photo'] = $path;
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function delete($id)
    {
        $student = Student::findOrFail($id);

        // Delete photo if exists
        if ($student->photo && Storage::disk('public')->exists($student->photo)) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
