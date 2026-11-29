<?php

namespace Tests\Feature;

use App\Jobs\SendCommunicationJob;
use App\Models\AuditLog;
use App\Models\CommunicationLog;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use App\Services\Communication\CommunicationService;
use App\Services\Communication\Email\EmailService;
use App\Services\Communication\Sms\MockSmsProvider;
use App\Services\Communication\Sms\Msg91SmsProvider;
use App\Services\Communication\Sms\SmsManager;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class CommunicationFoundationTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $teacher;
    protected User $accountant;

    protected function setUp(): void
    {
        parent::setUp();

        MockSmsProvider::clear();

        $this->superAdmin = User::create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@bagdeschool.in',
            'username' => 'superadmin',
            'password' => Hash::make('password123'),
            'user_type' => 'super_admin',
            'code' => 'SA_COMM',
        ]);

        $this->teacher = User::create([
            'name' => 'Teacher User',
            'email' => 'teacher@bagdeschool.in',
            'username' => 'teacher1',
            'password' => Hash::make('password123'),
            'user_type' => 'teacher',
            'code' => 'TCH_COMM',
        ]);

        $this->accountant = User::create([
            'name' => 'Accountant User',
            'email' => 'accountant@bagdeschool.in',
            'username' => 'accountant1',
            'password' => Hash::make('password123'),
            'user_type' => 'accountant',
            'code' => 'ACC_COMM',
        ]);

        // Seed sample notification templates
        NotificationTemplate::create([
            'code' => 'attendance_absent',
            'name' => 'Student Absence Alert',
            'channel' => 'both',
            'subject' => 'Absence Notice - {student_name}',
            'body' => 'Dear Parent, your child {student_name} was marked absent on {date}. - {school_name}',
            'dlt_template_id' => '1107161234567890123',
            'language' => 'en',
            'variables' => ['student_name', 'date', 'school_name'],
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_access_communication_settings()
    {
        $this->actingAs($this->superAdmin);

        $response = $this->get(route('communication.index'));

        $response->assertStatus(200);
        $response->assertSee('Communication Integration Foundation', false);
        $response->assertSee('TRAI DLT Settings', false);
        $response->assertSee('Notification Templates', false);
    }

    public function test_non_super_admin_denied_from_communication_settings()
    {
        $this->actingAs($this->teacher);
        $this->get(route('communication.index'))->assertStatus(403);

        $this->actingAs($this->accountant);
        $this->get(route('communication.index'))->assertStatus(403);
    }

    public function test_communication_settings_update_and_audit_logging()
    {
        $this->actingAs($this->superAdmin);

        $settings = [
            'sms_enabled' => '1',
            'sms_provider' => 'mock',
            'sms_msg91_auth_key' => 'secret_api_key_12345',
            'sms_msg91_sender_id' => 'BSMSCH',
            'sms_msg91_entity_id' => '11015522334455',
            'mail_enabled' => '1',
            'mail_host' => 'smtp.bagdeschool.in',
            'mail_port' => 587,
            'mail_encryption' => 'tls',
            'mail_username' => 'notifications@bagdeschool.in',
            'mail_password' => 'super_secret_smtp_pass',
            'mail_from_name' => 'Bagde School System',
            'mail_from_address' => 'notifications@bagdeschool.in',
        ];

        $response = $this->put(route('communication.settings.update'), $settings);

        $response->assertRedirect();
        $response->assertSessionHas('flash_success');

        // Check database persistence
        $this->assertEquals('mock', Setting::where('type', 'sms_provider')->first()->description);
        $this->assertEquals('BSMSCH', Setting::where('type', 'sms_msg91_sender_id')->first()->description);
        $this->assertEquals('smtp.bagdeschool.in', Setting::where('type', 'mail_host')->first()->description);
        $this->assertEquals('587', Setting::where('type', 'mail_port')->first()->description);

        // Verify Audit Log was recorded
        $log = AuditLog::where('event', 'communication_settings_updated')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertEquals($this->superAdmin->id, $log->actor_id);
    }

    public function test_credential_masking_helper()
    {
        $secret = 'MySecretPassword123';
        $masked = EmailService::maskSecret($secret);

        $this->assertNotEquals($secret, $masked);
        $this->assertStringContainsString('••', $masked);
        $this->assertEquals('My', substr($masked, 0, 2));
        $this->assertEquals('23', substr($masked, -2));
    }

    public function test_notification_template_rendering_and_variable_substitution()
    {
        $template = NotificationTemplate::where('code', 'attendance_absent')->first();

        $variables = [
            'student_name' => 'Aarav Patel',
            'date' => '22-10-2026',
            'school_name' => 'Delhi Public Academy',
        ];

        $rendered = $template->renderBody($variables);

        $this->assertStringContainsString('Aarav Patel', $rendered);
        $this->assertStringContainsString('22-10-2026', $rendered);
        $this->assertStringContainsString('Delhi Public Academy', $rendered);
        $this->assertStringNotContainsString('{student_name}', $rendered);

        // Missing variables detection
        $missing = $template->getMissingVariables(['student_name' => 'Aarav']);
        $this->assertContains('date', $missing);
        $this->assertContains('school_name', $missing);
        $this->assertNotContains('student_name', $missing);
    }

    public function test_mock_sms_provider_dispatches_and_records_communication_log()
    {
        $mockDriver = new MockSmsProvider();
        SmsManager::setDriver($mockDriver);

        $commService = new CommunicationService();

        $result = $commService->dispatchTemplateNotification(
            templateCode: 'attendance_absent',
            recipientPhone: '+919876543210',
            variables: [
                'student_name' => 'Pooja Sharma',
                'date' => '22-10-2026',
            ]
        );

        $this->assertTrue($result['success']);
        $this->assertEquals('sent', $result['results']['sms']);

        // Check Mock SMS received the message
        $this->assertEquals(1, MockSmsProvider::count());
        $this->assertTrue(MockSmsProvider::hasSentTo('+919876543210'));

        // Check CommunicationLog record
        $log = CommunicationLog::where('channel', 'sms')->where('recipient', '+919876543210')->first();
        $this->assertNotNull($log);
        $this->assertEquals('sent', $log->status);
        $this->assertEquals('mock', $log->provider);
        $this->assertEquals('attendance_absent', $log->template_code);

        SmsManager::setDriver(null);
    }

    public function test_msg91_provider_validates_dlt_template_and_credentials()
    {
        // Unconfigured MSG91 provider
        $unconfigured = new Msg91SmsProvider(null, null, null);
        $this->assertFalse($unconfigured->isConfigured());

        $response = $unconfigured->send('+919876543210', 'Hello');
        $this->assertFalse($response->isSuccess());
        $this->assertStringContainsString('not configured', $response->getErrorMessage());

        // Configured MSG91 provider but missing DLT Template ID
        $configuredNoDlt = new Msg91SmsProvider('auth_key_123', 'BSMSCH', '11002233');
        $this->assertTrue($configuredNoDlt->isConfigured());

        $dltResponse = $configuredNoDlt->send('+919876543210', 'Hello', []); // no dlt_template_id
        $this->assertFalse($dltResponse->isSuccess());
        $this->assertStringContainsString('DLT Template ID', $dltResponse->getErrorMessage());
    }

    public function test_failed_sms_delivery_records_failure_log()
    {
        $mockDriver = new MockSmsProvider();
        $mockDriver->setFailure(true, 'Gateway Timeout (504)');
        SmsManager::setDriver($mockDriver);

        $commService = new CommunicationService();

        $result = $commService->dispatchTemplateNotification(
            templateCode: 'attendance_absent',
            recipientPhone: '+919111222333',
            variables: [
                'student_name' => 'Rohan Verma',
                'date' => '22-10-2026',
            ]
        );

        $this->assertEquals('failed', $result['results']['sms']);

        $log = CommunicationLog::where('recipient', '+919111222333')->first();
        $this->assertNotNull($log);
        $this->assertEquals('failed', $log->status);
        $this->assertStringContainsString('Gateway Timeout', $log->error_message);

        SmsManager::setDriver(null);
    }

    public function test_job_bounded_retries_and_queueable()
    {
        $job = new SendCommunicationJob(
            channel: 'sms',
            recipient: '+919876543210',
            message: 'Queued notification text',
            templateCode: 'attendance_absent'
        );

        $this->assertEquals(3, $job->tries);
        $this->assertEquals([10, 30, 60], $job->backoff);
    }

    public function test_test_sms_connection_rate_limiting()
    {
        $this->actingAs($this->superAdmin);

        \Illuminate\Support\Facades\RateLimiter::clear('test-sms:' . $this->superAdmin->id);

        $mockDriver = new MockSmsProvider();
        SmsManager::setDriver($mockDriver);

        // Make 5 successful test calls
        for ($i = 0; $i < 5; $i++) {
            $response = $this->post(route('communication.test_sms'), [
                'phone' => '+919876543210',
                'message' => 'Test SMS Message ' . $i,
                'confirm_test' => 1,
            ]);
            $response->assertSessionHas('flash_success');
        }

        // 6th call should be rate limited
        $response = $this->post(route('communication.test_sms'), [
            'phone' => '+919876543210',
            'message' => 'Rate limited attempt',
            'confirm_test' => 1,
        ]);

        $response->assertSessionHas('flash_danger');
        $this->assertStringContainsString('rate limit', session('flash_danger'));

        SmsManager::setDriver(null);
    }
}
