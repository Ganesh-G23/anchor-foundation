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
        Schema::create('donation_utilizations', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('donation_type_id')->default(1);
            $table->integer('donation_id')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->date('utilization_date')->nullable();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            $table->text('attachments')->nullable();
            $table->integer('payment_type_id')->nullable();
            $table->string('payment_reference_no')->nullable();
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
        Schema::dropIfExists('donation_utilizations');
    }
};
