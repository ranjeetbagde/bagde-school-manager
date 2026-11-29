<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('admission_number', 100)->unique();
            $table->date('admission_date');
            $table->string('first_name', 100);
            $table->string('middle_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->date('date_of_birth');
            $table->string('gender', 20); // male, female, other
            $table->string('blood_group', 10)->nullable();
            $table->string('caste_category', 50)->nullable()->default('General'); // General, OBC, SC, ST, EWS
            $table->string('religion', 50)->nullable()->default('Hindu');
            $table->string('mother_tongue', 50)->nullable()->default('Hindi');
            $table->string('aadhaar_number', 100)->nullable(); // Masked/Encrypted
            $table->string('apaar_id', 50)->nullable()->index(); // Indian APAAR / PEN ID
            $table->string('emergency_phone', 20)->nullable();
            $table->string('primary_email', 100)->nullable();

            // Indian Address Fields
            $table->string('address_line_1', 255)->nullable();
            $table->string('address_line_2', 255)->nullable();
            $table->string('village_city', 100)->nullable();
            $table->string('taluka_tehsil', 100)->nullable();
            $table->string('district', 100)->nullable();
            $table->string('state', 100)->default('Madhya Pradesh');
            $table->string('pin_code', 10)->nullable();

            // Guardian Information
            $table->string('father_name', 100)->nullable();
            $table->string('father_phone', 20)->nullable();
            $table->string('father_occupation', 100)->nullable();
            $table->string('mother_name', 100)->nullable();
            $table->string('mother_phone', 20)->nullable();
            $table->string('mother_occupation', 100)->nullable();
            $table->string('guardian_name', 100)->nullable();
            $table->string('guardian_phone', 20)->nullable();
            $table->string('guardian_relation', 50)->nullable();

            $table->string('status', 30)->default('active'); // active, alumni, withdrawn, suspended
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('student_academic_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id')->index();
            $table->unsignedBigInteger('academic_session_id')->index();
            $table->unsignedBigInteger('class_id')->index();
            $table->unsignedBigInteger('section_id')->index();
            $table->unsignedInteger('roll_number')->nullable();
            $table->string('enrollment_status', 30)->default('enrolled'); // enrolled, promoted, retained, graduated, transferred, dropped
            $table->decimal('attendance_percentage', 5, 2)->nullable();
            $table->string('final_grade', 10)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            // Unique enrollment per student per academic session
            $table->unique(['student_id', 'academic_session_id'], 'student_session_unique');
            // Unique roll number within section for given session
            $table->unique(['academic_session_id', 'class_id', 'section_id', 'roll_number'], 'session_class_sec_roll_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_academic_records');
        Schema::dropIfExists('students');
    }
};
