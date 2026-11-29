<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = [
        'name',
        'my_class_id',
        'class_id',
        'active',
        'teacher_id',
        'capacity',
        'room_number',
    ];

    public function my_class()
    {
        return $this->belongsTo(MyClass::class);
    }

    public function school_class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function teacher_assignments()
    {
        return $this->hasMany(TeacherClassAssignment::class);
    }

    public function student_record()
    {
        return $this->hasMany(StudentRecord::class);
    }

    public function student_academic_records()
    {
        return $this->hasMany(StudentAcademicRecord::class);
    }
}
