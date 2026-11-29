<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function testAuditLogCreationAndSanitization(): void
    {
        $student = Student::create([
            'admission_number' => 'BSM/AUD/001',
            'admission_date' => '2026-04-10',
            'first_name' => 'Kavita',
            'last_name' => 'Rao',
            'date_of_birth' => '2016-03-25',
            'gender' => 'female',
        ]);

        $log = AuditLog::log(
            'student_created',
            $student,
            null,
            [
                'admission_number' => 'BSM/AUD/001',
                'name' => 'Kavita Rao',
                'password' => 'secret12345',
                'pin' => '9988',
            ]
        );

        $this->assertDatabaseHas('audit_logs', [
            'event' => 'student_created',
            'auditable_type' => Student::class,
            'auditable_id' => (string) $student->id,
        ]);

        $this->assertEquals('[FILTERED]', $log->new_values['password']);
        $this->assertEquals('[FILTERED]', $log->new_values['pin']);
        $this->assertEquals('Kavita Rao', $log->new_values['name']);
    }
}
