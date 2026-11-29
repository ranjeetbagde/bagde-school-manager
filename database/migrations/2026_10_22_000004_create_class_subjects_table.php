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
        Schema::table('subjects', function (Blueprint $table) {
            if (!Schema::hasColumn('subjects', 'code')) {
                $table->string('code', 30)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('subjects', 'type')) {
                $table->string('type', 30)->default('theory')->after('code'); // theory, practical, both, co-curricular
            }
            if (!Schema::hasColumn('subjects', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('type');
            }
        });

        Schema::create('class_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('class_id')->index();
            $table->unsignedBigInteger('subject_id')->index();
            $table->unsignedBigInteger('academic_session_id')->nullable()->index();
            $table->decimal('credits', 4, 2)->nullable()->default(1.00);
            $table->decimal('max_marks_ca', 5, 2)->default(20.00);
            $table->decimal('max_marks_exam', 5, 2)->default(80.00);
            $table->decimal('pass_marks', 5, 2)->default(33.00);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();

            $table->unique(['class_id', 'subject_id', 'academic_session_id'], 'class_sub_session_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subjects');

        Schema::table('subjects', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('subjects', 'code')) $cols[] = 'code';
            if (Schema::hasColumn('subjects', 'type')) $cols[] = 'type';
            if (Schema::hasColumn('subjects', 'is_active')) $cols[] = 'is_active';
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
