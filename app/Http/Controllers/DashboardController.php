<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $maleStudents = Student::where('gender', 'Male')->count();
        $femaleStudents = Student::where('gender', 'Female')->count();
        $otherStudents = Student::where('gender', 'Other')->count(); // included for completeness

        // Get 5 recently added students
        $recentStudents = Student::orderBy('created_at', 'desc')->take(5)->get();

        // Get distribution of students by course for Chart.js
        $courseData = Student::select('course', DB::raw('count(*) as total'))
            ->groupBy('course')
            ->get();

        $courses = $courseData->pluck('course')->toArray();
        $studentCounts = $courseData->pluck('total')->toArray();

        return view('dashboard', compact(
            'totalStudents',
            'maleStudents',
            'femaleStudents',
            'otherStudents',
            'recentStudents',
            'courses',
            'studentCounts'
        ));
    }
}
