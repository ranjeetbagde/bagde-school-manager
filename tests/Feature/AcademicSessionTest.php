<?php

namespace Tests\Feature;

use App\Models\AcademicSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AcademicSessionTest extends TestCase
{
    use RefreshDatabase;

    public function testAcademicSessionCreationWithIndianFormat(): void
    {
        $session = AcademicSession::create([
            'name' => '2026-2027',
            'code' => 'AY2026-27',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
            'status' => 'active',
            'description' => 'Indian Academic Year 2026-2027',
        ]);

        $this->assertDatabaseHas('academic_sessions', [
            'name' => '2026-2027',
            'code' => 'AY2026-27',
            'is_current' => 1,
            'status' => 'active',
        ]);
    }

    public function testMakeCurrentAtomicallyDeactivatesOtherSessions(): void
    {
        $session1 = AcademicSession::create([
            'name' => '2025-2026',
            'code' => 'AY2025-26',
            'start_date' => '2025-04-01',
            'end_date' => '2026-03-31',
            'is_current' => true,
            'status' => 'active',
        ]);

        $session2 = AcademicSession::create([
            'name' => '2026-2027',
            'code' => 'AY2026-27',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => false,
            'status' => 'upcoming',
        ]);

        $this->assertTrue($session1->fresh()->is_current);
        $this->assertFalse($session2->fresh()->is_current);

        // Switch active session to session 2
        $session2->makeCurrent();

        $this->assertFalse($session1->fresh()->is_current);
        $this->assertTrue($session2->fresh()->is_current);
        $this->assertEquals($session2->id, AcademicSession::current()->first()->id);
    }
}
