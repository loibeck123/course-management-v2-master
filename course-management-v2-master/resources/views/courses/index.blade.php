@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-white">Danh sách khóa học</h2>
        <a href="{{ route('courses.create') }}" class="btn btn-primary shadow-sm">+ Thêm mới</a>
    </div>

    {{-- --- FORM TÌM KIẾM VÀ LỌC (Yêu cầu 3.1 & 3.2) --- --}}
    <div class="card bg-dark border-secondary mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('courses.index') }}" method="GET" class="row g-3">
                {{-- Tìm kiếm theo tên --}}
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                           placeholder="Nhập tên khóa học..." value="{{ request('search') }}">
                </div>

                {{-- Lọc theo khoảng giá --}}
                <div class="col-md-3">
                    <select name="price_range" class="form-select bg-dark text-white border-secondary">
                        <option value="">-- Mọi mức giá --</option>
                        <option value="0-500000" {{ request('price_range') == '0-500000' ? 'selected' : '' }}>Dưới 500k</option>
                        <option value="500000-1000000" {{ request('price_range') == '500000-1000000' ? 'selected' : '' }}>500k - 1tr</option>
                        <option value="1000000+" {{ request('price_range') == '1000000+' ? 'selected' : '' }}>Trên 1tr</option>
                    </select>
                </div>

                {{-- Sắp xếp --}}
                <div class="col-md-3">
                    <select name="sort" class="form-select bg-dark text-white border-secondary">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-info text-white w-100">Lọc</button>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Thông báo thành công --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Bảng danh sách --}}
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-bordered align-middle mb-0 text-white">
            <thead class="table-dark">
                <tr>
                    <th style="width: 100px;">Ảnh</th>
                    <th>Tên khóa học</th>
                    <th>Giá</th>
                    <th>Số bài học</th>
                    <th>Trạng thái</th>
                    <th style="width: 150px;">Hành động</th>
                </tr>
            </thead>
            <tbody class="bg-dark">
                @forelse($courses as $course)
                <tr>
                    {{-- Sử dụng Accessor image_url từ Model --}}
                    <td class="text-center">
                        <img src="{{ $course->image_url }}" 
                             alt="{{ $course->name }}" 
                             style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #444;">
                    </td>
                    
                    <td class="fw-bold text-info">{{ $course->name }}</td>
                    
                    <td>{{ number_format($course->price) }} VNĐ</td>
                    
                    {{-- Hiển thị số bài học (Yêu cầu 2.1) --}}
                    <td class="text-center">{{ $course->lessons_count ?? 0 }} bài</td>
                    
                    {{-- ĐÂY LÀ CHỖ BẠN CẦN: Sử dụng Accessor status_label từ Model --}}
                    <td>
                        {!! $course->status_label !!}
                    </td>
                    
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">Sửa</a>
                            
                            <form action="{{ route('courses.destroy', $course->id) }}" method="POST">
                                @csrf 
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">Xóa</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Không tìm thấy khóa học nào phù hợp.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Phân trang (Giữ lại các tham số lọc trên URL) --}}
    <div class="d-flex justify-content-center mt-4 pb-5">
        {{ $courses->appends(request()->all())->links() }}
    </div>
</div>
@endsection