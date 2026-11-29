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
        Schema::create('communication_logs', function (Blueprint $table) {
            $table->id();
            $table->string('channel', 20);            // sms, email
            $table->string('recipient', 150);         // sanitized phone or email
            $table->string('template_code', 50)->nullable()->index();
            $table->string('subject', 255)->nullable();
            $table->text('message_preview')->nullable(); // sanitized content summary
            $table->string('provider', 50);           // log, mock, msg91, smtp
            $table->enum('status', ['queued', 'sent', 'failed'])->default('queued')->index();
            $table->string('provider_response_code', 50)->nullable();
            $table->text('provider_response_body')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedInteger('attempts')->default(1);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communication_logs');
    }
};
