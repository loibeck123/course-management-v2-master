<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Đếm tổng số khóa học (Yêu cầu 2.7)
        $totalCourses = Course::count();

        // 2. Đếm tổng số sinh viên (Yêu cầu 2.7)
        $totalStudents = Student::count();

        // 3. Tính giá trị hệ thống / Tổng doanh thu (Yêu cầu 3.3)
        // Cách tính: Tổng giá của tất cả các lượt đăng ký trong bảng enrollments
        $totalRevenue = Course::join('enrollments', 'courses.id', '=', 'enrollments.course_id')
                              ->sum('courses.price');

        // 4. Lấy 5 khóa học mới nhất để hiển thị nhanh (Yêu cầu 2.7)
        $recentCourses = Course::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalCourses', 
            'totalStudents', 
            'totalRevenue', 
            'recentCourses'
        ));
    }
}