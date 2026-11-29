<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AcademicSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'start_date',
        'end_date',
        'is_current',
        'status',
        'description',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_current' => 'boolean',
    ];

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'upcoming']);
    }

    public function student_academic_records()
    {
        return $this->hasMany(StudentAcademicRecord::class);
    }

    public function teacher_assignments()
    {
        return $this->hasMany(TeacherClassAssignment::class);
    }

    /**
     * Mark this academic session as the only current session.
     */
    public function makeCurrent(): void
    {
        DB::transaction(function () {
            static::query()->where('id', '!=', $this->id)->update(['is_current' => false]);
            $this->update(['is_current' => true, 'status' => 'active']);
        });
    }
}
