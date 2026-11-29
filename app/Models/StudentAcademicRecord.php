<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAcademicRecord extends Model
{
    use HasFactory;

    protected $table = 'student_academic_records';

    protected $fillable = [
        'student_id',
        'academic_session_id',
        'class_id',
        'section_id',
        'roll_number',
        'enrollment_status',
        'attendance_percentage',
        'final_grade',
        'remarks',
    ];

    protected $casts = [
        'roll_number' => 'integer',
        'attendance_percentage' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function academic_session()
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function school_class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
