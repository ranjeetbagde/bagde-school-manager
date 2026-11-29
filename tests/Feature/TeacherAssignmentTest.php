<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherClassAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function testTeacherAssignmentAndAuthorization(): void
    {
        $session = AcademicSession::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
        ]);

        $class = SchoolClass::create(['name' => 'Class 10', 'code' => 'C10']);
        $sectionA = Section::create(['name' => 'A', 'class_id' => $class->id, 'my_class_id' => $class->id]);
        $sectionB = Section::create(['name' => 'B', 'class_id' => $class->id, 'my_class_id' => $class->id]);

        $subjectMath = Subject::create(['name' => 'Mathematics', 'code' => 'MATH01', 'slug' => 'math', 'my_class_id' => $class->id, 'teacher_id' => 1]);
        $subjectScience = Subject::create(['name' => 'Science', 'code' => 'SCI01', 'slug' => 'science', 'my_class_id' => $class->id, 'teacher_id' => 1]);

        $teacher = Teacher::create([
            'employee_code' => 'TCH-2026-001',
            'first_name' => 'Rajesh',
            'last_name' => 'Sharma',
            'qualification' => 'M.Sc, B.Ed',
            'designation' => 'TGT Mathematics',
            'is_active' => true,
        ]);

        // Assign Rajesh as Class Teacher for Section A
        TeacherClassAssignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'section_id' => $sectionA->id,
            'subject_id' => null,
            'academic_session_id' => $session->id,
            'role' => 'class_teacher',
            'is_active' => true,
        ]);

        // Assign Rajesh as Subject Teacher for Mathematics in Section A
        TeacherClassAssignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'section_id' => $sectionA->id,
            'subject_id' => $subjectMath->id,
            'academic_session_id' => $session->id,
            'role' => 'subject_teacher',
            'is_active' => true,
        ]);

        // Assert Rajesh is assigned to Section A
        $this->assertTrue($teacher->isAssignedToSection($sectionA->id, $session->id));

        // Assert Rajesh is NOT assigned to Section B
        $this->assertFalse($teacher->isAssignedToSection($sectionB->id, $session->id));

        // Assert Rajesh is authorized for Mathematics in Section A
        $this->assertTrue($teacher->isAuthorizedForSubject($subjectMath->id, $sectionA->id, $session->id));

        // Assert Rajesh is NOT authorized for Science in Section A
        $this->assertFalse($teacher->isAuthorizedForSubject($subjectScience->id, $sectionA->id, $session->id));
    }
}
