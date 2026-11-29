<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helpers\Qs;
use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\CommunicationLog;
use App\Models\NotificationTemplate;
use App\Models\Setting;
use App\Repositories\SettingRepo;
use App\Services\Communication\CommunicationService;
use App\Services\Communication\Email\EmailService;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    protected SettingRepo $setting;
    protected CommunicationService $commService;

    public function __construct(SettingRepo $setting, CommunicationService $commService)
    {
        $this->setting = $setting;
        $this->commService = $commService;
        $this->middleware('super_admin');
    }

    public function index()
    {
        $settingsRaw = $this->setting->all()->pluck('description', 'type')->toArray();

        // Safe credential masking for interface
        $maskedSettings = [
            'sms_enabled' => $settingsRaw['sms_enabled'] ?? '1',
            'sms_provider' => $settingsRaw['sms_provider'] ?? 'log',
            'sms_msg91_auth_key' => EmailService::maskSecret($settingsRaw['sms_msg91_auth_key'] ?? ''),
            'sms_msg91_auth_key_is_set' => !empty($settingsRaw['sms_msg91_auth_key']),
            'sms_msg91_sender_id' => $settingsRaw['sms_msg91_sender_id'] ?? '',
            'sms_msg91_entity_id' => $settingsRaw['sms_msg91_entity_id'] ?? '',
            'mail_enabled' => $settingsRaw['mail_enabled'] ?? '1',
            'mail_host' => $settingsRaw['mail_host'] ?? config('mail.mailers.smtp.host', 'smtp.mailtrap.io'),
            'mail_port' => $settingsRaw['mail_port'] ?? config('mail.mailers.smtp.port', 587),
            'mail_encryption' => $settingsRaw['mail_encryption'] ?? config('mail.mailers.smtp.encryption', 'tls'),
            'mail_username' => $settingsRaw['mail_username'] ?? config('mail.mailers.smtp.username', ''),
            'mail_password' => EmailService::maskSecret($settingsRaw['mail_password'] ?? ''),
            'mail_password_is_set' => !empty($settingsRaw['mail_password']),
            'mail_from_name' => $settingsRaw['mail_from_name'] ?? config('mail.from.name', 'Bagde School Manager'),
            'mail_from_address' => $settingsRaw['mail_from_address'] ?? config('mail.from.address', 'noreply@bagdeschool.in'),
        ];

        $templates = NotificationTemplate::orderBy('code')->get();
        $recentLogs = CommunicationLog::latest('id')->take(30)->get();

        return view('pages.super_admin.communication', compact('maskedSettings', 'templates', 'recentLogs'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'sms_enabled' => 'nullable|in:0,1',
            'sms_provider' => 'required|in:log,mock,msg91',
            'sms_msg91_auth_key' => 'nullable|string|max:100',
            'sms_msg91_sender_id' => 'nullable|string|max:10',
            'sms_msg91_entity_id' => 'nullable|string|max:50',
            'mail_enabled' => 'nullable|in:0,1',
            'mail_host' => 'required|string|max:150',
            'mail_port' => 'required|numeric|between:1,65535',
            'mail_encryption' => 'required|in:tls,ssl,none',
            'mail_username' => 'nullable|string|max:150',
            'mail_password' => 'nullable|string|max:150',
            'mail_from_name' => 'required|string|max:150',
            'mail_from_address' => 'required|email|max:150',
        ]);

        $oldSettings = $this->setting->all()->pluck('description', 'type')->toArray();

        foreach ($validated as $key => $val) {
            // Ignore masked password/key if user left it unchanged
            if (in_array($key, ['mail_password', 'sms_msg91_auth_key']) && (empty($val) || str_contains($val, '•••'))) {
                continue;
            }

            $this->setting->update($key, (string) $val);
        }

        // Audit Log changes with sanitized secrets
        AuditLog::log('communication_settings_updated', null, $oldSettings, $validated);

        return back()->with('flash_success', 'Communication provider settings saved successfully.');
    }

    public function updateTemplate(Request $request, $id)
    {
        $template = NotificationTemplate::findOrFail($id);

        $validated = $request->validate([
            'subject' => 'nullable|string|max:255',
            'body' => 'required|string',
            'dlt_template_id' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $template->update($validated);

        AuditLog::log('notification_template_updated', $template);

        return back()->with('flash_success', "Template '{$template->name}' updated successfully.");
    }

    public function testSms(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|min:10|max:15',
            'message' => 'required|string|max:160',
            'confirm_test' => 'required|accepted',
        ]);

        $response = $this->commService->sendTestSms(
            $validated['phone'],
            $validated['message']
        );

        if ($response->isSuccess()) {
            return back()->with('flash_success', "Test SMS dispatched successfully. Ref ID: {$response->getMessageId()}");
        }

        return back()->with('flash_danger', "Test SMS delivery failed: {$response->getErrorMessage()}");
    }

    public function testEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:100',
            'message' => 'required|string|max:500',
            'confirm_test' => 'required|accepted',
        ]);

        $success = $this->commService->sendTestEmail(
            $validated['email'],
            $validated['subject'],
            $validated['message']
        );

        if ($success) {
            return back()->with('flash_success', "Test Email dispatched successfully to {$validated['email']}.");
        }

        return back()->with('flash_danger', "Test Email failed to send. Please check your SMTP settings and logs.");
    }
}
