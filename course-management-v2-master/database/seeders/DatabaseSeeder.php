<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void {
    // Tạo 10 sinh viên mẫu
    \App\Models\Student::factory(10)->create();

    // Gán ngẫu nhiên sinh viên vào các khóa học (Enrollment)
    $courses = \App\Models\Course::all();
    \App\Models\Student::all()->each(function ($student) use ($courses) {
        $student->courses()->attach(
            $courses->random(rand(1, 3))->pluck('id')->toArray(),
            ['enrolled_at' => now()]
        );
    });
}
}
