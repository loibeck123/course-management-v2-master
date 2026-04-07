<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            ['name' => 'Lập trình PHP Laravel từ cơ bản đến nâng cao', 'price' => 500000],
            ['name' => 'Thiết kế giao diện với Bootstrap 5', 'price' => 300000],
            ['name' => 'Xây dựng Web bán hàng với Flutter', 'price' => 750000],
            ['name' => 'Làm chủ Python cho AI và Big Data', 'price' => 1200000],
            ['name' => 'Phát triển Mobile App với React Native', 'price' => 850000],
            ['name' => 'Quản trị Database với MySQL/SQL Server', 'price' => 450000],
            ['name' => 'Docker và Kubernetes cho người mới bắt đầu', 'price' => 990000],
            ['name' => 'Lập trình Java Spring Boot thực chiến', 'price' => 600000],
            ['name' => 'Kỹ năng làm việc nhóm cho sinh viên IT', 'price' => 0],
            ['name' => 'Tiếng Anh chuyên ngành Công nghệ thông tin', 'price' => 200000],
        ];

        foreach ($courses as $item) {
            Course::create([
                'name' => $item['name'],
                'slug' => Str::slug($item['name']),
                'price' => $item['price'],
                'description' => 'Đây là nội dung mô tả chi tiết cho khóa học ' . $item['name'],
                'status' => 'published',
                'image' => null, // Bạn có thể thêm ảnh sau
            ]);
        }
    }
}