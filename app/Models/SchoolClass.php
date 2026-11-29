<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'name',
        'code',
        'stage',
        'stream',
        'order_index',
        'is_active',
        'my_class_id',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order_index' => 'integer',
    ];

    public function sections()
    {
        return $this->hasMany(Section::class, 'class_id');
    }

    public function class_subjects()
    {
        return $this->hasMany(ClassSubject::class, 'class_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'class_subjects', 'class_id', 'subject_id')
                    ->withPivot('credits', 'max_marks_ca', 'max_marks_exam', 'pass_marks', 'is_optional');
    }

    public function student_academic_records()
    {
        return $this->hasMany(StudentAcademicRecord::class, 'class_id');
    }
}
