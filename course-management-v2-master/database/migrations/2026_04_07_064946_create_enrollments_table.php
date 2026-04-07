<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('enrollments', function (Blueprint $table) {
        $table->id(); // Luôn nên có ID tự tăng cho bảng
        $table->foreignId('course_id')->constrained();
        $table->foreignId('student_id')->constrained();
        $table->timestamp('enrolled_at')->useCurrent();
        $table->timestamps(); // Chỉ giữ lại 1 dòng này ở cuối
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
