<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentAcademicRecord;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentLongitudinalHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function testStudentPermanentIdentityCreationWithIndianDemographics(): void
    {
        $student = Student::create([
            'admission_number' => 'BSM/2026/001',
            'admission_date' => '2026-04-15',
            'first_name' => 'Aarav',
            'last_name' => 'Patel',
            'date_of_birth' => '2015-08-20',
            'gender' => 'male',
            'blood_group' => 'B+',
            'caste_category' => 'OBC',
            'religion' => 'Hindu',
            'mother_tongue' => 'Hindi',
            'village_city' => 'Bhopal',
            'taluka_tehsil' => 'Huzur',
            'district' => 'Bhopal',
            'state' => 'Madhya Pradesh',
            'pin_code' => '462001',
            'father_name' => 'Suresh Patel',
            'mother_name' => 'Sunita Patel',
            'emergency_phone' => '9876543210',
            'status' => 'active',
        ]);

        $this->assertEquals('Aarav Patel', $student->full_name);
        $this->assertDatabaseHas('students', [
            'admission_number' => 'BSM/2026/001',
            'district' => 'Bhopal',
            'state' => 'Madhya Pradesh',
        ]);
    }

    public function testPreservesStudentAcademicHistoryAcrossSessions(): void
    {
        $session1 = AcademicSession::create(['name' => '2025-2026', 'start_date' => '2025-04-01', 'end_date' => '2026-03-31', 'is_current' => false]);
        $session2 = AcademicSession::create(['name' => '2026-2027', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_current' => true]);

        $class5 = SchoolClass::create(['name' => 'Class 5', 'code' => 'C5', 'order_index' => 8]);
        $class6 = SchoolClass::create(['name' => 'Class 6', 'code' => 'C6', 'order_index' => 9]);

        $section5A = Section::create(['name' => 'A', 'class_id' => $class5->id, 'my_class_id' => $class5->id]);
        $section6A = Section::create(['name' => 'A', 'class_id' => $class6->id, 'my_class_id' => $class6->id]);

        $student = Student::create([
            'admission_number' => 'BSM/2025/101',
            'admission_date' => '2025-04-10',
            'first_name' => 'Priya',
            'last_name' => 'Sharma',
            'date_of_birth' => '2014-06-12',
            'gender' => 'female',
            'state' => 'Madhya Pradesh',
        ]);

        // Year 1 Enrollment: Class 5A, Roll #12
        $record1 = $student->enrollInSession($session1->id, $class5->id, $section5A->id, 12, 'promoted');

        // Year 2 Promotion: Class 6A, Roll #14
        $record2 = $student->enrollInSession($session2->id, $class6->id, $section6A->id, 14, 'enrolled');

        // Assert student has exactly 2 longitudinal records
        $this->assertCount(2, $student->academic_records);

        // Verify Session 1 historical record is unchanged
        $this->assertEquals($class5->id, $student->academic_records()->where('academic_session_id', $session1->id)->first()->class_id);
        $this->assertEquals(12, $student->academic_records()->where('academic_session_id', $session1->id)->first()->roll_number);

        // Verify Session 2 current record
        $this->assertEquals($class6->id, $student->current_academic_record->class_id);
        $this->assertEquals(14, $student->current_academic_record->roll_number);
    }

    public function testPreventsDuplicateEnrollmentInSameSession(): void
    {
        $session = AcademicSession::create(['name' => '2026-2027', 'start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_current' => true]);
        $class = SchoolClass::create(['name' => 'Class 1', 'code' => 'C1']);
        $sectionA = Section::create(['name' => 'A', 'class_id' => $class->id, 'my_class_id' => $class->id]);

        $student = Student::create([
            'admission_number' => 'BSM/2026/002',
            'admission_date' => '2026-04-10',
            'first_name' => 'Rohit',
            'last_name' => 'Verma',
            'date_of_birth' => '2019-01-10',
            'gender' => 'male',
        ]);

        // First enrollment
        StudentAcademicRecord::create([
            'student_id' => $student->id,
            'academic_session_id' => $session->id,
            'class_id' => $class->id,
            'section_id' => $sectionA->id,
            'roll_number' => 1,
            'enrollment_status' => 'enrolled',
        ]);

        // Attempt second enrollment for the same student in the same session
        $this->expectException(QueryException::class);

        StudentAcademicRecord::create([
            'student_id' => $student->id,
            'academic_session_id' => $session->id,
            'class_id' => $class->id,
            'section_id' => $sectionA->id,
            'roll_number' => 2,
            'enrollment_status' => 'enrolled',
        ]);
    }
}
