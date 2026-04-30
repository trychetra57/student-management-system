<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $students = \App\Models\Student::latest('enrollment_date')->take(5)->get();
    
    return view('dashboard', [
        'students' => $students,
        'totalStudents' => \App\Models\Student::count(),
        'activeCourses' => \App\Models\Student::distinct('course')->count('course')
    ]);
});
