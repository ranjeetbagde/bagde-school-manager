<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSubject extends Model
{
    use HasFactory;

    protected $table = 'class_subjects';

    protected $fillable = [
        'class_id',
        'subject_id',
        'academic_session_id',
        'credits',
        'max_marks_ca',
        'max_marks_exam',
        'pass_marks',
        'is_optional',
    ];

    protected $casts = [
        'credits' => 'decimal:2',
        'max_marks_ca' => 'decimal:2',
        'max_marks_exam' => 'decimal:2',
        'pass_marks' => 'decimal:2',
        'is_optional' => 'boolean',
    ];

    public function school_class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function academic_session()
    {
        return $this->belongsTo(AcademicSession::class, 'academic_session_id');
    }
}
