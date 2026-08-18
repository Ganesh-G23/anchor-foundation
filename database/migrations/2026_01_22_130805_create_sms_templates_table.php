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
        Schema::create('sms_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Template name/identifier (e.g., 'otp_verification', 'donation_confirmation')
            $table->string('template_id')->nullable(); // SMS gateway template ID (if required by provider)
            $table->text('template'); // SMS template with variables (e.g., "Your OTP is {otp}. Valid for {minutes} minutes.")
            $table->text('variables')->nullable(); // JSON array of variable names used in template (e.g., ["otp", "minutes", "name"])
            $table->text('description')->nullable(); // Description of when this template is used
            $table->integer('status')->default(1); // 1 = active, 0 = inactive
            $table->string('provider')->default('default'); // SMS provider name (e.g., 'twilio', 'msg91', 'aws')
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('name');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sms_templates');
    }
};
