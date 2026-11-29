<?php

namespace Database\Seeders;

use App\Models\AcademicSession;
use App\Models\ClassType;
use App\Models\MyClass;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\ClassSubject;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IndianSchoolDataSeeder extends Seeder
{
    /**
     * Seed India-first academic sessions, classes, sections, and subjects.
     */
    public function run(): void
    {
        // 1. Academic Sessions
        $currentSession = AcademicSession::updateOrCreate(
            ['name' => '2026-2027'],
            [
                'code' => 'AY2026-27',
                'start_date' => '2026-04-01',
                'end_date' => '2027-03-31',
                'is_current' => true,
                'status' => 'active',
                'description' => 'Academic Year 2026-2027',
            ]
        );

        AcademicSession::updateOrCreate(
            ['name' => '2025-2026'],
            [
                'code' => 'AY2025-26',
                'start_date' => '2025-04-01',
                'end_date' => '2026-03-31',
                'is_current' => false,
                'status' => 'completed',
                'description' => 'Academic Year 2025-2026',
            ]
        );

        // 2. India School Classes Structure (Pre-Primary to Higher Secondary)
        $classesData = [
            ['name' => 'Nursery', 'code' => 'NUR', 'stage' => 'Pre-Primary', 'stream' => 'General', 'order_index' => 1],
            ['name' => 'LKG', 'code' => 'LKG', 'stage' => 'Pre-Primary', 'stream' => 'General', 'order_index' => 2],
            ['name' => 'UKG', 'code' => 'UKG', 'stage' => 'Pre-Primary', 'stream' => 'General', 'order_index' => 3],
            ['name' => 'Class 1', 'code' => 'C1', 'stage' => 'Primary', 'stream' => 'General', 'order_index' => 4],
            ['name' => 'Class 2', 'code' => 'C2', 'stage' => 'Primary', 'stream' => 'General', 'order_index' => 5],
            ['name' => 'Class 3', 'code' => 'C3', 'stage' => 'Primary', 'stream' => 'General', 'order_index' => 6],
            ['name' => 'Class 4', 'code' => 'C4', 'stage' => 'Primary', 'stream' => 'General', 'order_index' => 7],
            ['name' => 'Class 5', 'code' => 'C5', 'stage' => 'Primary', 'stream' => 'General', 'order_index' => 8],
            ['name' => 'Class 6', 'code' => 'C6', 'stage' => 'Middle', 'stream' => 'General', 'order_index' => 9],
            ['name' => 'Class 7', 'code' => 'C7', 'stage' => 'Middle', 'stream' => 'General', 'order_index' => 10],
            ['name' => 'Class 8', 'code' => 'C8', 'stage' => 'Middle', 'stream' => 'General', 'order_index' => 11],
            ['name' => 'Class 9', 'code' => 'C9', 'stage' => 'Secondary', 'stream' => 'General', 'order_index' => 12],
            ['name' => 'Class 10', 'code' => 'C10', 'stage' => 'Secondary', 'stream' => 'General', 'order_index' => 13],
            ['name' => 'Class 11 Science', 'code' => 'C11-SCI', 'stage' => 'Higher Secondary', 'stream' => 'Science', 'order_index' => 14],
            ['name' => 'Class 11 Commerce', 'code' => 'C11-COM', 'stage' => 'Higher Secondary', 'stream' => 'Commerce', 'order_index' => 15],
            ['name' => 'Class 12 Science', 'code' => 'C12-SCI', 'stage' => 'Higher Secondary', 'stream' => 'Science', 'order_index' => 16],
            ['name' => 'Class 12 Commerce', 'code' => 'C12-COM', 'stage' => 'Higher Secondary', 'stream' => 'Commerce', 'order_index' => 17],
        ];

        // Legacy my_classes bridge: sections.my_class_id has an FK to
        // my_classes and a unique index on (name, my_class_id), so each
        // new class needs a matching legacy my_classes row. Match by name
        // where a legacy row already exists (e.g. 'Class 7'), else create it.
        $stageTypeMap = [
            'Pre-Primary' => 'Nursery',
            'Primary' => 'Primary',
            'Middle' => 'Middle School',
            'Secondary' => 'Higher Secondary',
            'Higher Secondary' => 'Higher Secondary',
        ];

        foreach ($classesData as $classInfo) {
            $schoolClass = SchoolClass::updateOrCreate(
                ['code' => $classInfo['code']],
                $classInfo
            );

            $legacyClass = MyClass::firstOrCreate(
                ['name' => $classInfo['name']],
                ['class_type_id' => ClassType::where('name', $stageTypeMap[$classInfo['stage']])->first()->id]
            );

            // Create Sections A and B for each class
            foreach (['A', 'B'] as $secName) {
                Section::updateOrCreate(
                    ['name' => $secName, 'my_class_id' => $legacyClass->id],
                    [
                        'class_id' => $schoolClass->id,
                        'capacity' => 45,
                        'room_number' => 'R-' . $schoolClass->order_index . $secName,
                        'active' => 1,
                    ]
                );
            }
        }

        // 3. Subject Catalog
        $subjectsData = [
            ['name' => 'Hindi', 'code' => 'HIN01', 'type' => 'theory'],
            ['name' => 'English', 'code' => 'ENG01', 'type' => 'theory'],
            ['name' => 'Mathematics', 'code' => 'MATH01', 'type' => 'theory'],
            ['name' => 'Science', 'code' => 'SCI01', 'type' => 'both'],
            ['name' => 'Social Science', 'code' => 'SST01', 'type' => 'theory'],
            ['name' => 'Sanskrit', 'code' => 'SKT01', 'type' => 'theory'],
            ['name' => 'Computer Applications', 'code' => 'COMP01', 'type' => 'both'],
            ['name' => 'Physics', 'code' => 'PHY01', 'type' => 'both'],
            ['name' => 'Chemistry', 'code' => 'CHEM01', 'type' => 'both'],
            ['name' => 'Biology', 'code' => 'BIO01', 'type' => 'both'],
            ['name' => 'Accountancy', 'code' => 'ACC01', 'type' => 'theory'],
            ['name' => 'Economics', 'code' => 'ECO01', 'type' => 'theory'],
            ['name' => 'Physical Education', 'code' => 'PED01', 'type' => 'co-curricular'],
        ];

        foreach ($subjectsData as $subInfo) {
            // Match on the unique index (my_class_id, name): the legacy
            // SubjectsTableSeeder already creates 'Mathematics' for every
            // class, so update that row instead of inserting a duplicate.
            Subject::updateOrCreate(
                ['my_class_id' => 1, 'name' => $subInfo['name']],
                [
                    'code' => $subInfo['code'],
                    'slug' => Str::slug($subInfo['name']),
                    'type' => $subInfo['type'],
                    'is_active' => true,
                    'teacher_id' => 1,
                ]
            );
        }

        // 4. India-First School Settings
        $settings = [
            'current_session' => '2026-2027',
            'system_name' => 'Bagde Public School',
            'system_title' => 'BPS',
            'phone' => '9876543210',
            'address' => 'Waraseoni, Dist. Balaghat, Madhya Pradesh, India',
            'system_email' => 'demo@bagdeenterprises.in',
            'currency' => 'INR',
            'currency_symbol' => '₹',
            'country' => 'India',
            'default_state' => 'Madhya Pradesh',
            'affiliated_board' => 'CBSE / State Board',
            'timezone' => 'Asia/Kolkata',
        ];

        foreach ($settings as $key => $val) {
            Setting::updateOrCreate(
                ['type' => $key],
                ['description' => $val]
            );
        }
    }
}
