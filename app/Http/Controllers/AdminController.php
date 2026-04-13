<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Subject;
use App\Models\Mark;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalSubjects = Subject::count();
        
        $passedStudents = Mark::where('grade', '!=', 'F')->distinct('student_id')->count();
        $failedStudents = Mark::where('grade', 'F')->distinct('student_id')->count();
        
        return view('admin.dashboard', compact('totalStudents', 'totalSubjects', 'passedStudents', 'failedStudents'));
    }

    public function students()
    {
        $students = Student::with('user')->get();
        return view('admin.students.index', compact('students'));
    }

    public function studentsCreate()
    {
        return view('admin.students.create');
    }

    public function studentsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'roll_number' => 'required|string|unique:students,roll_number|max:255',
            'class' => 'required|string|max:255',
        ]);

        Student::create([
            'name' => $request->name,
            'roll_number' => $request->roll_number,
            'class' => $request->class,
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Student added successfully!');
    }

    public function subjects()
    {
        $subjects = Subject::all();
        return view('admin.subjects.index', compact('subjects'));
    }

    public function subjectsCreate()
    {
        return view('admin.subjects.create');
    }

    public function subjectsStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:subjects,code|max:255',
        ]);

        Subject::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject added successfully!');
    }

    public function marksCreate()
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('admin.marks.create', compact('students', 'subjects'));
    }

    public function marksStore(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'marks_obtained' => 'required|integer|min:0|max:100'
        ]);

        $marks = $request->marks_obtained;
        $grade = Mark::calculateGrade($marks);

        Mark::updateOrCreate(
            ['student_id' => $request->student_id, 'subject_id' => $request->subject_id],
            ['marks_obtained' => $marks, 'total_marks' => 100, 'grade' => $grade]
        );

        return redirect()->back()->with('success', 'Marks updated successfully!');
    }
}
