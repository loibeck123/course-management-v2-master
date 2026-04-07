<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Course extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name', 
        'slug', 
        'description', 
        'price', 
        'image', 
        'status'
    ];

    /**
     * TỰ ĐỘNG LẤY ĐƯỜNG DẪN ẢNH (Accessor)
     * Giúp hiển thị ảnh mượt mà hơn ở View bằng cách gọi $course->image_url
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        // Trả về ảnh mặc định nếu không có ảnh (Yêu cầu 2.1)
        return asset('images/no-image.png'); 
    }

    /**
     * YÊU CẦU 3.5: Query Scope để lọc dữ liệu chuyên nghiệp
     */
    // Chỉ lấy các khóa học đã xuất bản
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Lọc theo khoảng giá (Yêu cầu 3.2 & 3.5)
    public function scopePriceBetween($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }
// YÊU CẦU 3.1: Tìm kiếm theo tên khóa học
    public function scopeSearch($query, $keyword)
    {
        if ($keyword) {
            return $query->where('name', 'LIKE', "%{$keyword}%");
        }
        return $query;
    }

    // YÊU CẦU 3.2: Sắp xếp dữ liệu linh hoạt (Theo giá, ngày tạo, số học viên)
    public function scopeSorted($query, $sortBy = 'latest')
    {
        return match ($sortBy) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'oldest' => $query->orderBy('created_at', 'asc'),
            default => $query->orderBy('created_at', 'desc'), // Mặc định mới nhất
        };
    }
    /**
     * YÊU CẦU 2.2: Thiết lập các mối quan hệ (Relationships)
     */

    // Quan hệ 1-N: Một khóa học có nhiều bài học (Yêu cầu 2.2)
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    // Quan hệ N-N: Một khóa học có nhiều sinh viên đăng ký (Yêu cầu 2.2)
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    // Quan hệ 1-N: Để đếm số lượt đăng ký hoặc tính tổng doanh thu (Yêu cầu 3.3)
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    protected static function booted()
{
    // Lắng nghe sự kiện 'creating' (trước khi bản ghi được lưu vào DB)
    static::creating(function ($course) {
        // Nếu trường slug đang trống, hệ thống tự lấy tên khóa học để tạo slug
        if (empty($course->slug)) {
            $course->slug = Str::slug($course->name);
        }
        
    });
}
// Hàm này giúp tạo ra một thuộc tính ảo tên là status_label
public function getStatusLabelAttribute()
{
    return $this->status === 'published' 
        ? '<span class="badge bg-success">Đã đăng</span>' 
        : '<span class="badge bg-secondary">Nháp</span>';
}
}