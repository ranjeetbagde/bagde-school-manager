<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'code',
        'type',
        'is_active',
        'my_class_id',
        'teacher_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function my_class()
    {
        return $this->belongsTo(MyClass::class);
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function class_subjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_subjects', 'subject_id', 'class_id');
    }

    public function teacher_assignments()
    {
        return $this->hasMany(TeacherClassAssignment::class);
    }
}
