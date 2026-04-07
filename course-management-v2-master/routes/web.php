<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;

// Trang chủ Dashboard
Route::get('/', function () {
    $totalCourses = \App\Models\Course::count();
    $totalStudents = \App\Models\Student::count();
    $totalRevenue = \App\Models\Course::join('enrollments', 'courses.id', '=', 'enrollments.course_id')
                                      ->sum('courses.price');
    
    return view('dashboard', compact('totalCourses', 'totalStudents', 'totalRevenue'));
});

// Route CRUD Khóa học
Route::resource('courses', CourseController::class);