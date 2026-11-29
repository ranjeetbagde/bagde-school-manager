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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // e.g., 'Nursery', 'LKG', 'UKG', 'Class 1', 'Class 10', 'Class 12'
            $table->string('code', 30)->unique()->nullable(); // e.g., 'NUR', 'C1', 'C10'
            $table->string('stage', 50)->default('Primary'); // Pre-Primary, Primary, Middle, Secondary, Higher Secondary
            $table->string('stream', 50)->nullable()->default('General'); // General, Science, Commerce, Arts
            $table->unsignedInteger('order_index')->default(0)->index(); // For sorting
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('my_class_id')->nullable()->index(); // Bridge to legacy my_classes table
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
