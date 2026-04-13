<?php

namespace App\Http\Controllers;

use App\Models\Mark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function dashboard(Request $request)
    {
        $student = null;

        if (Auth::check() && Auth::user()->student) {
            $student = Auth::user()->student;
        } elseif ($request->has('roll_number')) {
            $student = \App\Models\Student::where('roll_number', $request->input('roll_number'))->first();
            if (!$student) {
                return redirect()->route('student.dashboard')->with('error', 'No student found with that Roll Number.');
            }
        }

        if (!$student) {
            return view('student.search');
        }

        $marks = Mark::with('subject')->where('student_id', $student->id)->get();
        
        $totalPoints = 0;
        $totalSubjects = $marks->count();
        $hasFailed = false;

        foreach ($marks as $mark) {
            if ($mark->grade === 'F') {
                $hasFailed = true;
            }
            $totalPoints += Mark::calculatePoint($mark->grade);
        }

        $gpa = 0.0;
        if ($totalSubjects > 0 && !$hasFailed) {
            $gpa = number_format($totalPoints / $totalSubjects, 2);
        } elseif ($hasFailed) {
            $gpa = 0.0; // Fail means GPA is 0.0 generally
        }

        return view('student.dashboard', compact('student', 'marks', 'gpa', 'hasFailed'));
    }
}
