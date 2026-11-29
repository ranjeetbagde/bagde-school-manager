<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'staff_record_id',
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'qualification',
        'specialization',
        'designation',
        'joining_date',
        'is_active',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function staff_record()
    {
        return $this->belongsTo(StaffRecord::class);
    }

    public function assignments()
    {
        return $this->hasMany(TeacherClassAssignment::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . ($this->last_name ?? ''));
    }

    /**
     * Check if teacher is assigned to a specific class section.
     */
    public function isAssignedToSection($sectionId, $sessionId = null): bool
    {
        $query = $this->assignments()->where('section_id', $sectionId)->where('is_active', true);
        if ($sessionId) {
            $query->where('academic_session_id', $sessionId);
        }
        return $query->exists();
    }

    /**
     * Check if teacher is authorized to teach/grade a specific subject in a section.
     */
    public function isAuthorizedForSubject($subjectId, $sectionId, $sessionId = null): bool
    {
        $query = $this->assignments()
            ->where('section_id', $sectionId)
            ->where('subject_id', $subjectId)
            ->where('is_active', true);

        if ($sessionId) {
            $query->where('academic_session_id', $sessionId);
        }

        return $query->exists();
    }
}
