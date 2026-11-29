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
        Schema::table('sections', function (Blueprint $table) {
            if (!Schema::hasColumn('sections', 'class_id')) {
                $table->unsignedBigInteger('class_id')->nullable()->after('my_class_id');
            }
            if (!Schema::hasColumn('sections', 'capacity')) {
                $table->unsignedInteger('capacity')->default(40)->after('teacher_id');
            }
            if (!Schema::hasColumn('sections', 'room_number')) {
                $table->string('room_number', 50)->nullable()->after('capacity');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('sections', 'class_id')) {
                $columns[] = 'class_id';
            }
            if (Schema::hasColumn('sections', 'capacity')) {
                $columns[] = 'capacity';
            }
            if (Schema::hasColumn('sections', 'room_number')) {
                $columns[] = 'room_number';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
