<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\AcademicSession;
use App\Models\ClassType;
use App\Models\MyClass;
use App\Models\Section;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherClassAssignment;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $academicSession;
    protected $classType;
    protected $class10;
    protected $class12;
    protected $sec10A;
    protected $sec12A;
    protected $mathSubject;
    protected $scienceSubject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->academicSession = AcademicSession::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
        ]);

        $this->classType = ClassType::create(['name' => 'Secondary', 'code' => 'S']);

        $this->class10 = MyClass::create(['name' => 'Class 10', 'class_type_id' => $this->classType->id]);
        $this->class12 = MyClass::create(['name' => 'Class 12', 'class_type_id' => $this->classType->id]);

        $this->sec10A = Section::create([
            'name' => 'A',
            'my_class_id' => $this->class10->id,
            'active' => 1,
        ]);

        $this->sec12A = Section::create([
            'name' => 'A',
            'my_class_id' => $this->class12->id,
            'active' => 1,
        ]);

        $this->mathSubject = Subject::create([
            'name' => 'Mathematics',
            'slug' => 'math-10',
            'code' => 'MATH10',
            'my_class_id' => $this->class10->id,
            'teacher_id' => 999,
        ]);

        $this->scienceSubject = Subject::create([
            'name' => 'Science',
            'slug' => 'sci-10',
            'code' => 'SCI10',
            'my_class_id' => $this->class10->id,
            'teacher_id' => 999,
        ]);
    }

    public function test_guest_is_redirected_to_login_for_protected_routes()
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/students')->assertRedirect('/login');
        $this->get('/super_admin/settings')->assertRedirect('/login');
    }

    public function test_super_admin_can_access_settings_and_admin_modules()
    {
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@bagdeschool.in',
            'username' => 'superadmin',
            'password' => Hash::make('password'),
            'user_type' => 'super_admin',
            'code' => 'SA001',
        ]);

        $this->actingAs($superAdmin);

        $this->get('/super_admin/settings')->assertStatus(200);
        $this->get('/users')->assertStatus(200);
    }

    public function test_teacher_denied_from_settings_and_user_management()
    {
        $teacher = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@bagdeschool.in',
            'username' => 'teacher1',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'code' => 'TCH001',
        ]);

        $this->actingAs($teacher);

        $this->get('/super_admin/settings')->assertStatus(403);
        $this->get('/users')->assertStatus(403);
    }

    public function test_accountant_can_access_payments_but_denied_from_settings_and_users()
    {
        $accountant = User::create([
            'name' => 'Accountant User',
            'email' => 'accountant@bagdeschool.in',
            'username' => 'accountant1',
            'password' => Hash::make('password'),
            'user_type' => 'accountant',
            'code' => 'ACC001',
        ]);

        $this->actingAs($accountant);

        // Accountant can access payments
        $this->get('/payments')->assertStatus(200);

        // Accountant is denied sensitive settings and user management
        $this->get('/super_admin/settings')->assertStatus(403);
        $this->get('/users')->assertStatus(403);
    }

    public function test_teacher_access_limited_to_assigned_class()
    {
        $teacherUser = User::create([
            'name' => 'Teacher Ten',
            'email' => 'teacherten@bagdeschool.in',
            'username' => 'teacherten',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'code' => 'TCH010',
        ]);

        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'employee_code' => 'EMP-10',
            'first_name' => 'Teacher',
            'last_name' => 'Ten',
            'is_active' => true,
        ]);

        // Assign teacher to Class 10
        TeacherClassAssignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'academic_session_id' => $this->academicSession->id,
            'is_active' => true,
        ]);

        $this->actingAs($teacherUser);

        // Teacher can access assigned Class 10 student list
        $this->get(route('students.list', $this->class10->id))->assertStatus(200);

        // Teacher is DENIED access to unassigned Class 12 student list
        $this->get(route('students.list', $this->class12->id))->assertStatus(403);
    }

    public function test_teacher_denied_access_to_another_teachers_student_via_idor()
    {
        $teacherUser = User::create([
            'name' => 'Teacher Ten',
            'email' => 'teacherten2@bagdeschool.in',
            'username' => 'teacherten2',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'code' => 'TCH011',
        ]);

        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'employee_code' => 'EMP-11',
            'first_name' => 'Teacher',
            'last_name' => 'Ten',
            'is_active' => true,
        ]);

        // Assign to Class 10 only
        TeacherClassAssignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'academic_session_id' => $this->academicSession->id,
            'is_active' => true,
        ]);

        // Create student in Class 12 (different class)
        $studentUser12 = User::create([
            'name' => 'Class 12 Student',
            'email' => 'student12@bagdeschool.in',
            'username' => 'student12',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'code' => 'STU120',
        ]);

        $studentRec12 = StudentRecord::create([
            'user_id' => $studentUser12->id,
            'my_class_id' => $this->class12->id,
            'section_id' => $this->sec12A->id,
            'adm_no' => 'ADM-120',
            'session' => '2026-2027',
        ]);

        $this->actingAs($teacherUser);

        // Teacher attempting to view Class 12 student record directly via URL/IDOR
        $hashId = Qs::hash($studentRec12->id);
        $this->get(route('students.show', $hashId))->assertStatus(403);
    }

    public function test_parent_access_limited_to_linked_children()
    {
        $parentUser = User::create([
            'name' => 'Parent Ramesh',
            'email' => 'ramesh@bagdeschool.in',
            'username' => 'parent_ramesh',
            'password' => Hash::make('password'),
            'user_type' => 'parent',
            'code' => 'PRN001',
        ]);

        $otherParent = User::create([
            'name' => 'Parent Suresh',
            'email' => 'suresh@bagdeschool.in',
            'username' => 'parent_suresh',
            'password' => Hash::make('password'),
            'user_type' => 'parent',
            'code' => 'PRN002',
        ]);

        // Ramesh's child
        $childRamesh = User::create([
            'name' => 'Child Amit',
            'email' => 'amit@bagdeschool.in',
            'username' => 'student_amit',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'code' => 'STU001',
        ]);

        $childRameshRec = StudentRecord::create([
            'user_id' => $childRamesh->id,
            'my_parent_id' => $parentUser->id,
            'my_class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'adm_no' => 'ADM001',
            'session' => '2026-2027',
        ]);

        // Suresh's child
        $childSuresh = User::create([
            'name' => 'Child Priya',
            'email' => 'priya@bagdeschool.in',
            'username' => 'student_priya',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'code' => 'STU002',
        ]);

        $childSureshRec = StudentRecord::create([
            'user_id' => $childSuresh->id,
            'my_parent_id' => $otherParent->id,
            'my_class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'adm_no' => 'ADM002',
            'session' => '2026-2027',
        ]);

        $this->actingAs($parentUser);

        // Ramesh can view own child's record
        $hashOwnChild = Qs::hash($childRameshRec->id);
        $this->get(route('students.show', $hashOwnChild))->assertStatus(200);

        // Ramesh is DENIED access to Suresh's child (IDOR protection)
        $hashOtherChild = Qs::hash($childSureshRec->id);
        $this->get(route('students.show', $hashOtherChild))->assertStatus(403);
    }

    public function test_student_access_limited_to_own_records()
    {
        $studentA = User::create([
            'name' => 'Student A',
            'email' => 'studenta@bagdeschool.in',
            'username' => 'student_a',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'code' => 'STUA',
        ]);

        $studentARec = StudentRecord::create([
            'user_id' => $studentA->id,
            'my_class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'adm_no' => 'ADMA',
            'session' => '2026-2027',
        ]);

        $studentB = User::create([
            'name' => 'Student B',
            'email' => 'studentb@bagdeschool.in',
            'username' => 'student_b',
            'password' => Hash::make('password'),
            'user_type' => 'student',
            'code' => 'STUB',
        ]);

        $studentBRec = StudentRecord::create([
            'user_id' => $studentB->id,
            'my_class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'adm_no' => 'ADMB',
            'session' => '2026-2027',
        ]);

        $this->actingAs($studentA);

        // Student A can access own record
        $hashA = Qs::hash($studentARec->id);
        $this->get(route('students.show', $hashA))->assertStatus(200);

        // Student A cannot access Student B's record (IDOR)
        $hashB = Qs::hash($studentBRec->id);
        $this->get(route('students.show', $hashB))->assertStatus(403);
    }

    public function test_teacher_denied_from_grading_unassigned_subject()
    {
        $teacherUser = User::create([
            'name' => 'Math Teacher',
            'email' => 'mathteacher@bagdeschool.in',
            'username' => 'mathteacher',
            'password' => Hash::make('password'),
            'user_type' => 'teacher',
            'code' => 'TCH_MATH',
        ]);

        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'employee_code' => 'EMP-MATH',
            'first_name' => 'Math',
            'last_name' => 'Teacher',
            'is_active' => true,
        ]);

        // Assign only Mathematics
        TeacherClassAssignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $this->class10->id,
            'section_id' => $this->sec10A->id,
            'subject_id' => $this->mathSubject->id,
            'academic_session_id' => $this->academicSession->id,
            'is_active' => true,
        ]);

        $this->actingAs($teacherUser);

        // Teacher is permitted for Mathematics
        $this->assertTrue($teacherUser->canTeachSubject($this->mathSubject->id, $this->sec10A->id, $this->class10->id));

        // Teacher is DENIED for Science (not assigned)
        $this->assertFalse($teacherUser->canTeachSubject($this->scienceSubject->id, $this->sec10A->id, $this->class10->id));

        // Direct GET request to manage Science marks returns 403 Forbidden
        $response = $this->get(route('marks.manage', [1, $this->class10->id, $this->sec10A->id, $this->scienceSubject->id]));
        $response->assertStatus(403);
    }
}
