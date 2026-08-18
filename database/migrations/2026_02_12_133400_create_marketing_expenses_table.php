<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('marketing_expenses', function (Blueprint $table) {
            $table->id();
            $table->integer('donation_type_id')->default(1)->comment('1: causes, 2: initiatives');
            $table->integer('donation_id')->nullable();
            $table->string('title')->nullable();
            $table->string('remark')->nullable();
            $table->date('date')->nullable();
            $table->text('attachments')->nullable();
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
        Schema::dropIfExists('marketing_expenses');
    }
};
