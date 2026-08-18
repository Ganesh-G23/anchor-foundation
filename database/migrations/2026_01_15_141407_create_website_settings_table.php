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
        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('navbar_button_enabled')->default(0)->nullable();
            $table->string('navbar_button_text')->nullable();
            $table->string('navbar_button_url')->nullable();
            $table->tinyInteger('navbar_strip_enabled')->default(0)->nullable();
            $table->string('navbar_strip_text')->nullable();
            $table->string('navbar_strip_url')->nullable();
            $table->string('first_paragraph_title')->nullable();
            $table->string('first_paragraph_subtitle')->nullable();
            $table->string('second_paragraph_title')->nullable();
            $table->string('second_paragraph_subtitle')->nullable();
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
        Schema::dropIfExists('website_settings');
    }
};
