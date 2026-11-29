<?php

namespace Database\Seeders;

use App\Models\NotificationTemplate;
use Illuminate\Database\Seeder;

class NotificationTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'code' => 'attendance_absent',
                'name' => 'Student Absence Alert',
                'channel' => 'both',
                'subject' => 'Absence Notice - {student_name}',
                'body' => 'Dear Parent, your child {student_name} was marked absent on {date}. If unexpected, please contact {school_name}.',
                'dlt_template_id' => '1107161234567890123',
                'language' => 'en',
                'variables' => ['student_name', 'date', 'school_name'],
                'is_active' => true,
            ],
            [
                'code' => 'fee_reminder',
                'name' => 'Fee Payment Reminder',
                'channel' => 'both',
                'subject' => 'Fee Due Reminder - {student_name}',
                'body' => 'Dear Parent, fee of INR {amount} for {student_name} is due by {due_date}. Please pay promptly. - {school_name}',
                'dlt_template_id' => '1107161234567890124',
                'language' => 'en',
                'variables' => ['student_name', 'amount', 'due_date', 'school_name'],
                'is_active' => true,
            ],
            [
                'code' => 'payment_receipt',
                'name' => 'Fee Payment Receipt',
                'channel' => 'both',
                'subject' => 'Payment Receipt {receipt_no} - {student_name}',
                'body' => 'Dear Parent, fee payment of INR {amount} for {student_name} (Receipt: {receipt_no}) received with thanks. - {school_name}',
                'dlt_template_id' => '1107161234567890125',
                'language' => 'en',
                'variables' => ['student_name', 'amount', 'receipt_no', 'school_name'],
                'is_active' => true,
            ],
            [
                'code' => 'admission_confirmed',
                'name' => 'Student Admission Confirmation',
                'channel' => 'both',
                'subject' => 'Admission Confirmed - {student_name}',
                'body' => 'Congratulations! Admission of {student_name} in {class_name} is confirmed with Admission No {admission_no}. Welcome to {school_name}.',
                'dlt_template_id' => '1107161234567890126',
                'language' => 'en',
                'variables' => ['student_name', 'class_name', 'admission_no', 'school_name'],
                'is_active' => true,
            ],
            [
                'code' => 'announcement',
                'name' => 'School Announcement',
                'channel' => 'both',
                'subject' => '{title} - {school_name}',
                'body' => 'Notice from {school_name}: {title} - {message}',
                'dlt_template_id' => '1107161234567890127',
                'language' => 'en',
                'variables' => ['title', 'message', 'school_name'],
                'is_active' => true,
            ],
            [
                'code' => 'password_reset',
                'name' => 'Password Reset Alert',
                'channel' => 'both',
                'subject' => 'Security Alert: Password Reset Code',
                'body' => 'Your password reset code for {school_name} account is {reset_code}. Valid for 15 minutes. Do not share.',
                'dlt_template_id' => '1107161234567890128',
                'language' => 'en',
                'variables' => ['reset_code', 'school_name'],
                'is_active' => true,
            ],
        ];

        foreach ($templates as $t) {
            NotificationTemplate::updateOrCreate(
                ['code' => $t['code']],
                $t
            );
        }
    }
}
