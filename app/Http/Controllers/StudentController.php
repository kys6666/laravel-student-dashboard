<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
{
    $students = [
        ['name' => 'Juan Dela Cruz', 'active' => true],
        ['name' => 'Maria Santos', 'active' => false],
        ['name' => 'Pedro Penduko', 'active' => true],
    ];

    return view('students.index', compact('students'));
}

    public function show($id) { return "Showing student with ID: " . $id; }
    public function store(Request $request) { return "Student added successfully."; }
    public function update($id) { return "Student with ID {$id} updated."; }
    public function destroy($id) { return "Student with ID {$id} deleted."; }

    public function byStrand($strand)
    {
        return view('students.strand', compact('strand'));
    }
}