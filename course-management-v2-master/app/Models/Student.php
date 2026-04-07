<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'email'];

    // 1 Student -> đăng ký nhiều Course (belongsToMany)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}