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
        Schema::create('initiative_donations', function (Blueprint $table) {
            $table->id();
            $table->string('donation_number')->unique()->nullable();
            $table->integer('initiative_id')->nullable();
            $table->integer('order_id')->nullable();
            $table->string('donor_name')->nullable();
            $table->string('donor_email')->nullable();
            $table->string('company_name')->nullable();
            $table->string('pincode')->nullable();
            $table->string('city')->nullable();
            $table->string('house_number')->nullable();
            $table->decimal('amount', 10, 2);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('initiative_donations');
    }
};
