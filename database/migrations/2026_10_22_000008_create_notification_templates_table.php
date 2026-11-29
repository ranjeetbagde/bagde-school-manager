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
        Schema::create('notification_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->enum('channel', ['sms', 'email', 'both'])->default('both');
            $table->string('subject', 255)->nullable(); // Email subject
            $table->text('body');                        // Template body with {variables}
            $table->string('dlt_template_id', 100)->nullable(); // Indian SMS DLT Template ID
            $table->string('language', 10)->default('en');
            $table->json('variables')->nullable();       // Allowed variable placeholders
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_templates');
    }
};
