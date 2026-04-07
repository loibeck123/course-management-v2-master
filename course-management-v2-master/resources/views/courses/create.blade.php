@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="text-white">Thêm khóa học mới</h2>
    
    {{-- Hiển thị lỗi tổng quát nếu có --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="text-white">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tên khóa học</label>
            {{-- Thêm value="{{ old('name') }}" để giữ lại tên đã nhập nếu bị lỗi --}}
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ảnh khóa học</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Định dạng: jpg, png, jpeg. Tối đa 2MB.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Xuất bản</option>
            </select>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success px-4">Lưu khóa học</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary px-4">Hủy</a>
        </div>
    </form>
</div>
@endsection