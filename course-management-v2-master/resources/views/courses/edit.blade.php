@extends('layouts.master')

@section('content')
<div class="container mt-4">
    <h2 class="text-white">Chỉnh sửa khóa học: {{ $course->name }}</h2>

    <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data" class="text-white">
        @csrf
        @method('PUT') {{-- BẮT BUỘC phải có dòng này để Laravel hiểu là Update --}}

        <div class="mb-3">
            <label class="form-label">Tên khóa học</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Giá</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $course->price) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $course->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ảnh hiện tại</label><br>
            @if($course->image)
                <img src="{{ asset('storage/' . $course->image) }}" width="150" class="mb-2 rounded border border-secondary">
            @endif
            <input type="file" name="image" class="form-control">
            <small class="text-muted">Để trống nếu không muốn thay đổi ảnh.</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="draft" {{ $course->status == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                <option value="published" {{ $course->status == 'published' ? 'selected' : '' }}>Xuất bản</option>
            </select>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-warning px-4">Cập nhật thay đổi</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary px-4">Quay lại</a>
        </div>
    </form>
</div>
@endsection