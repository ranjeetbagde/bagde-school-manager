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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedInteger('staff_record_id')->nullable()->index();
            $table->string('employee_code', 50)->unique();
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('email', 100)->nullable()->index();
            $table->string('phone', 20)->nullable();
            $table->string('qualification', 100)->nullable(); // e.g., 'B.Ed, M.Sc Mathematics'
            $table->string('specialization', 100)->nullable();
            $table->string('designation', 50)->default('Teacher'); // PRT, TGT, PGT, Class Teacher, Headmaster
            $table->date('joining_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('teacher_class_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('teacher_id')->index();
            $table->unsignedBigInteger('class_id')->index();
            $table->unsignedBigInteger('section_id')->index();
            $table->unsignedBigInteger('subject_id')->nullable()->index(); // Nullable for dedicated Class Teacher role
            $table->unsignedBigInteger('academic_session_id')->index();
            $table->string('role', 40)->default('subject_teacher'); // class_teacher, subject_teacher, assistant_teacher
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            $table->unique(
                ['teacher_id', 'class_id', 'section_id', 'subject_id', 'academic_session_id', 'role'],
                'tca_unique_assignment'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_class_assignments');
        Schema::dropIfExists('teachers');
    }
};
