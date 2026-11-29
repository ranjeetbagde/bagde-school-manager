<?php

namespace Tests\Feature;

use App\Helpers\Qs;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\Setting;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SchoolSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected $superAdmin;
    protected $session2026;
    protected $session2027;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@bagdeschool.in',
            'username' => 'superadmin',
            'password' => Hash::make('password123'),
            'user_type' => 'super_admin',
            'code' => 'SA_CONFIG',
        ]);

        $this->session2026 = AcademicSession::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
        ]);

        $this->session2027 = AcademicSession::create([
            'name' => '2027-2028',
            'start_date' => '2027-04-01',
            'end_date' => '2028-03-31',
            'is_current' => false,
        ]);
    }

    public function test_super_admin_can_view_settings_interface()
    {
        $this->actingAs($this->superAdmin);

        $response = $this->get(route('settings'));

        $response->assertStatus(200);
        $response->assertSee('School Settings &amp; Configuration', false);
        $response->assertSee('India Address &amp; Geography', false);
        $response->assertSee('Asia/Kolkata');
        $response->assertSee('INR');
        $response->assertSee('₹');
    }

    public function test_school_settings_validation_and_persistence()
    {
        $this->actingAs($this->superAdmin);

        $settingsData = [
            'system_name' => 'Bagde International Academy',
            'system_title' => 'BIA-IND',
            'phone' => '+91 755 1234567',
            'system_email' => 'contact@bagdeacademy.edu.in',
            'address' => 'Plot 101, Education City, Ayodhya Bypass Road',
            'state' => 'Madhya Pradesh',
            'district' => 'Bhopal',
            'pincode' => '462041',
            'current_session' => '2027-2028',
            'timezone' => 'Asia/Kolkata',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'date_format' => 'DD-MM-YYYY',
            'language' => 'en',
            'affiliated_board' => 'CBSE',
            'school_working_days' => 'Monday - Saturday',
            'lock_exam' => 1,
        ];

        $response = $this->put(route('settings.update'), $settingsData);

        $response->assertRedirect();
        $response->assertSessionHas('flash_success');

        // Verify persistence in Settings table
        $this->assertEquals('Bagde International Academy', Setting::where('type', 'system_name')->first()->description);
        $this->assertEquals('BIA-IND', Setting::where('type', 'system_title')->first()->description);
        $this->assertEquals('2027-2028', Setting::where('type', 'current_session')->first()->description);
        $this->assertEquals('Madhya Pradesh', Setting::where('type', 'state')->first()->description);
        $this->assertEquals('Bhopal', Setting::where('type', 'district')->first()->description);
        $this->assertEquals('462041', Setting::where('type', 'pincode')->first()->description);
        $this->assertEquals('Asia/Kolkata', Setting::where('type', 'timezone')->first()->description);
        $this->assertEquals('INR', Setting::where('type', 'currency')->first()->description);
        $this->assertEquals('₹', Setting::where('type', 'currency_symbol')->first()->description);
        $this->assertEquals('CBSE', Setting::where('type', 'affiliated_board')->first()->description);
        $this->assertEquals('1', Setting::where('type', 'lock_exam')->first()->description);

        // Verify session switch synced to AcademicSession model
        $this->assertTrue($this->session2027->fresh()->is_current);
        $this->assertFalse($this->session2026->fresh()->is_current);
    }

    public function test_settings_validation_rejects_missing_required_fields()
    {
        $this->actingAs($this->superAdmin);

        $response = $this->put(route('settings.update'), [
            'system_name' => '', // required
            'address' => '',     // required
            'current_session' => '', // required
        ]);

        $response->assertSessionHasErrors(['system_name', 'address', 'current_session']);
    }

    public function test_non_admin_roles_denied_from_updating_settings()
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

        $response = $this->put(route('settings.update'), [
            'system_name' => 'Hacked School Name',
            'address' => 'Hacked Address',
            'current_session' => '2026-2027',
        ]);

        $response->assertStatus(403);
    }

    public function test_audit_log_created_on_settings_change_with_filtered_secrets()
    {
        $this->actingAs($this->superAdmin);

        $settingsData = [
            'system_name' => 'Audited Modern School',
            'system_title' => 'AMS',
            'address' => 'Civil Lines, Station Road',
            'current_session' => '2026-2027',
            'lock_exam' => 0,
        ];

        $this->put(route('settings.update'), $settingsData);

        $log = AuditLog::where('event', 'school_settings_updated')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertEquals($this->superAdmin->id, $log->actor_id);
        $this->assertEquals('super_admin', $log->actor_role);

        // Ensure no passwords or secret tokens are leaked in new_values
        $newValues = $log->new_values;
        $this->assertEquals('Audited Modern School', $newValues['system_name']);
        $this->assertArrayNotHasKey('password', $newValues);
        $this->assertArrayNotHasKey('secret', $newValues);
    }
}
