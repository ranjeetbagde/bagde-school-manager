<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\ClassSubject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolStructureTest extends TestCase
{
    use RefreshDatabase;

    public function testClassAndSectionRelationships(): void
    {
        $class = SchoolClass::create([
            'name' => 'Class 10',
            'code' => 'C10',
            'stage' => 'Secondary',
            'stream' => 'General',
            'order_index' => 13,
            'is_active' => true,
        ]);

        $sectionA = Section::create([
            'name' => 'A',
            'class_id' => $class->id,
            'my_class_id' => $class->id,
            'capacity' => 45,
            'room_number' => 'R-101',
            'active' => 1,
        ]);

        $sectionB = Section::create([
            'name' => 'B',
            'class_id' => $class->id,
            'my_class_id' => $class->id,
            'capacity' => 40,
            'room_number' => 'R-102',
            'active' => 1,
        ]);

        $this->assertCount(2, $class->sections);
        $this->assertEquals('Class 10', $sectionA->school_class->name);
        $this->assertEquals(45, $sectionA->capacity);
    }

    public function testSubjectAllocationToClass(): void
    {
        $session = AcademicSession::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
        ]);

        $class = SchoolClass::create([
            'name' => 'Class 9',
            'code' => 'C9',
            'stage' => 'Secondary',
        ]);

        $subject = Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH01',
            'slug' => 'mathematics',
            'type' => 'theory',
            'is_active' => true,
            'my_class_id' => $class->id,
            'teacher_id' => 1,
        ]);

        $classSubject = ClassSubject::create([
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'academic_session_id' => $session->id,
            'credits' => 4.00,
            'max_marks_ca' => 20.00,
            'max_marks_exam' => 80.00,
            'pass_marks' => 33.00,
            'is_optional' => false,
        ]);

        $this->assertEquals(100.00, $classSubject->max_marks_ca + $classSubject->max_marks_exam);
        $this->assertCount(1, $class->subjects);
        $this->assertEquals('Mathematics', $class->subjects->first()->name);
    }
}
