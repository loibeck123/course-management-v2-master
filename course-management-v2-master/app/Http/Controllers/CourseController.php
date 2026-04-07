<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest; // Import Request tùy chỉnh
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * Hiển thị danh sách khóa học với Phân trang, Tìm kiếm và Lọc
     */
    public function index(Request $request)
    {
        // YÊU CẦU 3.4: Tối ưu truy vấn N+1 bằng Eager Loading
        $query = Course::withCount('lessons');

        // YÊU CẦU 3.1: Tìm kiếm theo tên
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // YÊU CẦU 3.5: Sử dụng Query Scope để lọc giá (Code cực sạch)
        if ($request->filled('price_range')) {
            $range = $request->price_range;
            if ($range == '0-500000') {
                $query->priceBetween(0, 500000);
            } elseif ($range == '500000-1000000') {
                $query->priceBetween(500000, 1000000);
            } elseif ($range == '1000000+') {
                $query->where('price', '>', 1000000);
            }
        }

        // YÊU CẦU 3.2: Sắp xếp giá
        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest(); 
        }

        // YÊU CẦU 2.1: Phân trang (5 bản ghi/trang)
        $courses = $query->paginate(5);

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    /**
     * YÊU CẦU 3.6: Sử dụng Form Request để Validate
     */
    public function store(CourseRequest $request)
    {
        $data = $request->validated(); // Chỉ lấy các field đã qua validate
        
        $data['slug'] = Str::slug($request->name); // Tự sinh slug (Yêu cầu 2.1)

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'Thêm khóa học thành công!');
    }

    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    /**
     * YÊU CẦU 3.6: Cập nhật với Validation từ CourseRequest
     */
    public function update(CourseRequest $request, string $id)
    {
        $course = Course::findOrFail($id);
        $data = $request->validated();

        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'Cập nhật khóa học thành công!');
    }

    /**
     * YÊU CẦU 3.3: Soft Delete
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        $course->delete(); // Xóa mềm (dữ liệu vẫn còn trong DB)

        return redirect()->route('courses.index')->with('success', 'Đã xóa khóa học thành công!');
    }
}