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
        Schema::create('initiatives_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('initiative_id')->constrained('our_initiatives')->onDelete('cascade');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->date('add_date')->nullable();
            $table->longText('documents')->nullable();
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
        Schema::dropIfExists('initiatives_expenses');
    }
};
