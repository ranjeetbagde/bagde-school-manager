<?php

namespace App;

use App\Models\BloodGroup;
use App\Models\Lga;
use App\Models\Nationality;
use App\Models\Section;
use App\Models\StaffRecord;
use App\Models\State;
use App\Models\Student;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherClassAssignment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'username', 'email', 'phone', 'phone2', 'dob', 'gender', 'photo', 'address', 'bg_id', 'password', 'nal_id', 'state_id', 'lga_id', 'code', 'user_type', 'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /* -------------------------------------------------------------------------
     * Roles & Permissions
     * ------------------------------------------------------------------------- */

    public function isSuperAdmin(): bool
    {
        return $this->user_type === 'super_admin';
    }

    public function isAdmin(): bool
    {
        return in_array($this->user_type, ['admin', 'super_admin']);
    }

    public function isTeacher(): bool
    {
        return $this->user_type === 'teacher';
    }

    public function isAccountant(): bool
    {
        return $this->user_type === 'accountant';
    }

    public function isParent(): bool
    {
        return $this->user_type === 'parent';
    }

    public function isStudent(): bool
    {
        return $this->user_type === 'student';
    }

    public function hasRole(string $role): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        return $this->user_type === $role;
    }

    /* -------------------------------------------------------------------------
     * Anti-IDOR Authorization Methods
     * ------------------------------------------------------------------------- */

    /**
     * Check if this user is authorized to access a given student's record.
     *
     * @param StudentRecord|User|int|string $student
     * @return bool
     */
    public function canAccessStudent($student): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $studentUserId = null;
        $parentId = null;
        $classId = null;
        $sectionId = null;

        if ($student instanceof StudentRecord) {
            $studentUserId = $student->user_id;
            $parentId = $student->my_parent_id;
            $classId = $student->my_class_id;
            $sectionId = $student->section_id;
        } elseif ($student instanceof User) {
            $studentUserId = $student->id;
            $sr = $student->student_record ?? StudentRecord::where('user_id', $student->id)->first();
            if ($sr) {
                $parentId = $sr->my_parent_id;
                $classId = $sr->my_class_id;
                $sectionId = $sr->section_id;
            }
        } elseif (is_numeric($student)) {
            $sr = StudentRecord::where('user_id', $student)->orWhere('id', $student)->first();
            if ($sr) {
                $studentUserId = $sr->user_id;
                $parentId = $sr->my_parent_id;
                $classId = $sr->my_class_id;
                $sectionId = $sr->section_id;
            } else {
                $studentUserId = (int)$student;
            }
        }

        // Student can only access their own record
        if ($this->isStudent()) {
            return (int)$this->id === (int)$studentUserId;
        }

        // Parent can only access their linked child
        if ($this->isParent()) {
            return (int)$this->id === (int)$parentId;
        }

        // Teacher can only access students in assigned classes/sections
        if ($this->isTeacher()) {
            if ($sectionId && $this->canTeachSection($sectionId)) {
                return true;
            }
            if ($classId && $this->canTeachClass($classId)) {
                return true;
            }
            return false;
        }

        // Accountants and other roles are denied sensitive student records
        return false;
    }

    /**
     * Check if this user (teacher/admin) can access/teach a given class.
     */
    public function canTeachClass($classId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        if (!$this->isTeacher()) {
            return false;
        }

        // Check Phase C teacher assignments
        $teacher = $this->teacherProfile ?? Teacher::where('user_id', $this->id)->first();
        if ($teacher) {
            if (TeacherClassAssignment::where('teacher_id', $teacher->id)->where('class_id', $classId)->where('is_active', true)->exists()) {
                return true;
            }
        }

        // Check legacy subjects taught in class
        if (Subject::where('teacher_id', $this->id)->where('my_class_id', $classId)->exists()) {
            return true;
        }

        // Check legacy section teacher
        if (Section::where('teacher_id', $this->id)->where('my_class_id', $classId)->exists()) {
            return true;
        }

        return false;
    }

    /**
     * Check if this user can teach a given section.
     */
    public function canTeachSection($sectionId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        if (!$this->isTeacher()) {
            return false;
        }

        $teacher = $this->teacherProfile ?? Teacher::where('user_id', $this->id)->first();
        if ($teacher) {
            if (TeacherClassAssignment::where('teacher_id', $teacher->id)->where('section_id', $sectionId)->where('is_active', true)->exists()) {
                return true;
            }
        }

        if (Section::where('teacher_id', $this->id)->where('id', $sectionId)->exists()) {
            return true;
        }

        $sec = Section::find($sectionId);
        if ($sec && $this->canTeachClass($sec->my_class_id)) {
            return true;
        }

        return false;
    }

    /**
     * Check if this user can teach/grade a given subject.
     */
    public function canTeachSubject($subjectId, $sectionId = null, $classId = null): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        if (!$this->isTeacher()) {
            return false;
        }

        $teacher = $this->teacherProfile ?? Teacher::where('user_id', $this->id)->first();
        if ($teacher) {
            $q = TeacherClassAssignment::where('teacher_id', $teacher->id)
                ->where('subject_id', $subjectId)
                ->where('is_active', true);

            if ($sectionId) {
                $q->where(function($query) use ($sectionId) {
                    $query->where('section_id', $sectionId)->orWhereNull('section_id');
                });
            }

            if ($classId) {
                $q->where(function($query) use ($classId) {
                    $query->where('class_id', $classId)->orWhereNull('class_id');
                });
            }

            if ($q->exists()) {
                return true;
            }
        }

        // Legacy subject check
        if (Subject::where('id', $subjectId)->where('teacher_id', $this->id)->exists()) {
            return true;
        }

        return false;
    }

    /* -------------------------------------------------------------------------
     * Relationships
     * ------------------------------------------------------------------------- */

    public function student_record()
    {
        return $this->hasOne(StudentRecord::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    public function teacherProfile()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    public function lga()
    {
        return $this->belongsTo(Lga::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'nal_id');
    }

    public function blood_group()
    {
        return $this->belongsTo(BloodGroup::class, 'bg_id');
    }

    public function staff()
    {
        return $this->hasMany(StaffRecord::class);
    }
}
