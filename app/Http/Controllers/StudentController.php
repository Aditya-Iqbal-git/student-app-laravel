<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $Students = Student::all();
        return view('students.index', compact('Students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class' => 'required',
        ]);

        Student::create($request->all());

        return redirect()->back();
    }

    public function show(Student $student)
    {
        $transaction = $student->transaction()->latest()->get();
        return view('students.show', compact('student', 'transaction'));
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back();
    }
}
