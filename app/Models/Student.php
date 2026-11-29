<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'admission_number',
        'admission_date',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'blood_group',
        'caste_category',
        'religion',
        'mother_tongue',
        'aadhaar_number',
        'apaar_id',
        'emergency_phone',
        'primary_email',
        'address_line_1',
        'address_line_2',
        'village_city',
        'taluka_tehsil',
        'district',
        'state',
        'pin_code',
        'father_name',
        'father_phone',
        'father_occupation',
        'mother_name',
        'mother_phone',
        'mother_occupation',
        'guardian_name',
        'guardian_phone',
        'guardian_relation',
        'status',
    ];

    protected $casts = [
        'admission_date' => 'date',
        'date_of_birth' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function academic_records()
    {
        return $this->hasMany(StudentAcademicRecord::class);
    }

    public function current_academic_record()
    {
        return $this->hasOne(StudentAcademicRecord::class)
            ->whereHas('academic_session', function ($query) {
                $query->where('is_current', true);
            });
    }

    public function getFullNameAttribute(): string
    {
        $parts = array_filter([$this->first_name, $this->middle_name, $this->last_name]);
        return implode(' ', $parts);
    }

    /**
     * Enroll or promote student into an academic session.
     */
    public function enrollInSession($sessionId, $classId, $sectionId, $rollNumber = null, $status = 'enrolled'): StudentAcademicRecord
    {
        return $this->academic_records()->updateOrCreate(
            ['academic_session_id' => $sessionId],
            [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'roll_number' => $rollNumber,
                'enrollment_status' => $status,
            ]
        );
    }
}
