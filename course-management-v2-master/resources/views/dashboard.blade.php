@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-white">Bảng điều khiển hệ thống</h2>
    
    <div class="row">
        <div class="col-md-4">
            <div class="card bg-primary text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng khóa học</h5>
                    <p class="card-text fs-2">{{ $totalCourses }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white mb-3">
                <div class="card-body">
                    <h5 class="card-title">Tổng sinh viên</h5>
                    <p class="card-text fs-2">{{ $totalStudents }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning text-dark mb-3">
                <div class="card-body">
                    <h5 class="card-title">Giá trị hệ thống</h5>
                    <p class="card-text fs-2">{{ number_format($totalRevenue) }} VNĐ</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-light">Quản lý danh sách khóa học</a>
    </div>
</div>
@endsection